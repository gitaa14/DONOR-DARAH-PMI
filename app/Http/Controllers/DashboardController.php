<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\DonationHistory;
use App\Models\PhysicalExam;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_donors' => Donor::count(),
            'pending' => Donor::where('status', 'pending')->count(),
            'approved' => Donor::where('status', 'approved')->count(),
            'donated' => Donor::where('status', 'donated')->count(),
            'open_requests' => BloodRequest::whereIn('status', ['open', 'partially_fulfilled'])->count(),
            'emergency_requests' => BloodRequest::where('tingkat_urgensi', 'emergency')
                ->whereIn('status', ['open', 'partially_fulfilled'])->count(),
            'today_appointments' => Appointment::whereDate('tanggal', today())
                ->where('status', '!=', 'cancelled')->count(),
        ];

        $recentDonors = Donor::with('healthScreening')
            ->latest()
            ->take(10)
            ->get();

        $urgentRequests = BloodRequest::whereIn('tingkat_urgensi', ['urgent', 'emergency'])
            ->whereIn('status', ['open', 'partially_fulfilled'])
            ->latest()
            ->take(5)
            ->get();

        // Stok kantong darah yang belum disalurkan, per golongan
        $stok = DonationHistory::whereIn('status', ['collected', 'processed'])
            ->selectRaw('golongan_darah, rhesus, COUNT(*) as total, SUM(volume_ml) as volume')
            ->groupBy('golongan_darah', 'rhesus')
            ->orderBy('golongan_darah')
            ->orderBy('rhesus')
            ->get();

        // Darah yang sudah disalurkan ke mana
        $penyaluran = DonationHistory::with('donor')
            ->where('status', 'distributed')
            ->latest()
            ->take(8)
            ->get();

        // Data pendonor yang sudah selesai donor (pemeriksaan + hasil donor tersimpan)
        $riwayatDonorSelesai = DonationHistory::with(['donor'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'stats', 'recentDonors', 'urgentRequests', 'stok', 'penyaluran', 'riwayatDonorSelesai'
        ));
    }

    public function donors(Request $request)
    {
        $query = Donor::with(['healthScreening', 'appointments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('golongan_darah')) {
            $query->where('golongan_darah', $request->golongan_darah);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('registration_code', 'like', "%{$search}%");
            });
        }

        $donors = $query->latest()->paginate(15);

        return view('dashboard.donors', compact('donors'));
    }

    public function showDonor(string $code)
    {
        $donor = Donor::with([
            'healthScreening',
            'appointments',
            'physicalExams',
            'donationHistories.bloodRequest',
        ])->where('registration_code', $code)->firstOrFail();

        // Permintaan darah yang masih terbuka dengan golongan yang sama
        $openRequests = BloodRequest::whereIn('status', ['open', 'partially_fulfilled'])
            ->where('golongan_darah', $donor->golongan_darah)
            ->where('rhesus', $donor->rhesus)
            ->get();

        return view('dashboard.donor-detail', compact('donor', 'openRequests'));
    }

    // Check-in: petugas memasukkan / scan kode dari tiket QR
    public function checkin(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:50']);

        $kode = strtoupper(trim($request->kode));
        $donor = Donor::where('registration_code', $kode)->first();

        if (! $donor) {
            return back()->with('error', "Kode {$kode} tidak ditemukan.");
        }

        $jadwal = $donor->appointments()->where('status', 'scheduled')->latest()->first();

        if ($jadwal) {
            $jadwal->update(['status' => 'checked_in', 'checked_in_at' => now()]);
            $pesan = 'Check-in berhasil untuk ' . $donor->nama_lengkap . '.';
        } else {
            $pesan = 'Pendonor ditemukan, tetapi tidak ada jadwal aktif yang perlu di-check-in.';
        }

        return redirect()->route('admin.donors.show', $donor->registration_code)
            ->with('success', $pesan);
    }

    public function storePhysicalExam(Request $request, string $code)
    {
        $donor = Donor::where('registration_code', $code)->firstOrFail();

        $validated = $request->validate([
            'tekanan_darah_sistolik' => 'required|numeric|min:60|max:250',
            'tekanan_darah_diastolik' => 'required|numeric|min:40|max:150',
            'kadar_hb' => 'required|numeric|min:5|max:25',
            'berat_badan' => 'required|integer|min:30|max:200',
            'denyut_nadi' => 'nullable|integer|min:40|max:200',
            'suhu_tubuh' => 'nullable|numeric|min:35|max:42',
            'catatan' => 'nullable|string',
            'petugas' => 'nullable|string|max:100',
        ]);

        $exam = new PhysicalExam($validated);
        $exam->donor_id = $donor->id;
        $exam->appointment_id = $donor->appointments()->latest()->value('id');
        $exam->lolos_pemeriksaan = $exam->evaluateEligibility($donor->jenis_kelamin);
        $exam->save();

        return back()->with('success', 'Hasil pemeriksaan fisik berhasil disimpan. Status: ' .
            ($exam->lolos_pemeriksaan ? 'LOLOS' : 'TIDAK LOLOS'));
    }

    public function storeDonation(Request $request, string $code)
    {
        $donor = Donor::where('registration_code', $code)->firstOrFail();

        // Donor hanya boleh dicatat jika pemeriksaan fisik terakhir LOLOS
        $pemeriksaanTerakhir = $donor->physicalExams()->latest('id')->first();
        if (! $pemeriksaanTerakhir || ! $pemeriksaanTerakhir->lolos_pemeriksaan) {
            return back()->with('error', 'Catat pemeriksaan fisik yang LOLOS dulu sebelum mencatat hasil donor.');
        }

        $validated = $request->validate([
            'blood_request_id' => 'nullable|exists:blood_requests,id',
            'tanggal_donor' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'volume_ml' => 'required|integer|min:200|max:500',
            'hasil_uji_saring' => 'required|in:belum,non_reaktif,reaktif',
            'ditujukan_untuk' => 'nullable|string|max:255',
            'rumah_sakit_tujuan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $tujuan = $validated['rumah_sakit_tujuan'] ?? null;
        $requestId = $validated['blood_request_id'] ?? null;

        // Jika memilih permintaan darah, ambil tujuan otomatis
        if ($requestId) {
            $permintaan = BloodRequest::find($requestId);
            $tujuan = $tujuan ?: ($permintaan->rumah_sakit_tujuan ?: $permintaan->institusi);
            $validated['ditujukan_untuk'] = $validated['ditujukan_untuk'] ?? $permintaan->nama_pasien;
        }

        // Kantong yang reaktif tidak boleh disalurkan
        if ($validated['hasil_uji_saring'] === 'reaktif') {
            $status = 'discarded';
            $requestId = null;
            $tujuan = null;
        } elseif ($tujuan) {
            $status = 'distributed';
        } else {
            $status = 'collected'; // masuk stok
        }

        DonationHistory::create([
            'donor_id' => $donor->id,
            'appointment_id' => $pemeriksaanTerakhir->appointment_id,
            'blood_request_id' => $requestId,
            'tanggal_donor' => $validated['tanggal_donor'],
            'lokasi' => $validated['lokasi'],
            'golongan_darah' => $donor->golongan_darah,
            'rhesus' => $donor->rhesus,
            'volume_ml' => $validated['volume_ml'],
            'hasil_uji_saring' => $validated['hasil_uji_saring'],
            'ditujukan_untuk' => $validated['ditujukan_untuk'] ?? null,
            'rumah_sakit_tujuan' => $tujuan,
            'status' => $status,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $donor->update(['status' => 'donated']);

        if ($pemeriksaanTerakhir->appointment_id) {
            Appointment::where('id', $pemeriksaanTerakhir->appointment_id)->update(['status' => 'completed']);
        }

        // Perbarui status permintaan darah (terpenuhi sebagian / penuh)
        if ($requestId) {
            $req = BloodRequest::find($requestId);
            $terpenuhi = $req->donationHistories()->count();
            $req->update([
                'status' => $terpenuhi >= $req->jumlah_kantong ? 'fulfilled' : 'partially_fulfilled',
            ]);
        }

        $pesan = match ($status) {
            'discarded' => 'Riwayat donor dicatat. Kantong REAKTIF, tidak disalurkan.',
            'distributed' => 'Riwayat donor dicatat dan darah disalurkan ke ' . $tujuan . '.',
            default => 'Riwayat donor dicatat. Kantong masuk stok.',
        };

        return back()->with('success', $pesan);
    }
}
