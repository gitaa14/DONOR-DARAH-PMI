<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Donor;
use App\Models\HealthScreening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DonorRegistrationController extends Controller
{
    public function showForm()
    {
        $lokasiList = config('donor.lokasi');
        $jamList = config('donor.jam');

        return view('donor.register', compact('lokasiList', 'jamList'));
    }

    public function store(Request $request)
    {
        $umurMin = (int) config('donor.umur_min');
        $umurMax = (int) config('donor.umur_max');

        $validator = Validator::make($request->all(), [
            // Data Diri
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|digits:16|unique:donors,nik',
            'tanggal_lahir' => "required|date|before_or_equal:-{$umurMin} years|after_or_equal:-{$umurMax} years",
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'rhesus' => 'required|in:+,-',
            'alamat' => 'nullable|string',

            // Skrining Kesehatan
            'hipertensi' => 'nullable|boolean',
            'diabetes' => 'nullable|boolean',
            'riwayat_stroke' => 'nullable|boolean',
            'penyakit_jantung' => 'nullable|boolean',
            'hepatitis' => 'nullable|boolean',
            'hiv_aids' => 'nullable|boolean',
            'asma' => 'nullable|boolean',
            'epilepsi' => 'nullable|boolean',
            'tbc' => 'nullable|boolean',
            'malaria' => 'nullable|boolean',
            'kanker' => 'nullable|boolean',
            'penyakit_ginjal' => 'nullable|boolean',
            'kelainan_darah' => 'nullable|boolean',
            'penyakit_lainnya' => 'nullable|string',
            'pernah_operasi' => 'nullable|boolean',
            'detail_operasi' => 'nullable|string',
            'riwayat_kecelakaan' => 'nullable|boolean',
            'pernah_transfusi' => 'nullable|boolean',
            'sedang_obat' => 'nullable|boolean',
            'obat_yang_dikonsumsi' => 'nullable|string',
            'sedang_hamil' => 'nullable|boolean',
            'sedang_menstruasi' => 'nullable|boolean',
            'pernah_donor_sebelumnya' => 'nullable|boolean',
            'keterangan_donor_sebelumnya' => 'nullable|string|max:500',

            // Jadwal + permintaan khusus
            'lokasi' => ['required', Rule::in(config('donor.lokasi'))],
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => ['required', Rule::in(config('donor.jam'))],
            'permintaan_khusus' => 'nullable|string|max:500',
        ], [
            'nik.unique' => 'NIK sudah terdaftar sebagai pendonor.',
            'nik.digits' => 'NIK harus 16 angka.',
            'tanggal_lahir.before_or_equal' => "Umur pendonor minimal {$umurMin} tahun.",
            'tanggal_lahir.after_or_equal' => "Umur pendonor maksimal {$umurMax} tahun.",
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Data skrining kesehatan
        $screeningData = [
            'hipertensi' => $request->boolean('hipertensi'),
            'diabetes' => $request->boolean('diabetes'),
            'riwayat_stroke' => $request->boolean('riwayat_stroke'),
            'penyakit_jantung' => $request->boolean('penyakit_jantung'),
            'hepatitis' => $request->boolean('hepatitis'),
            'hiv_aids' => $request->boolean('hiv_aids'),
            'asma' => $request->boolean('asma'),
            'epilepsi' => $request->boolean('epilepsi'),
            'tbc' => $request->boolean('tbc'),
            'malaria' => $request->boolean('malaria'),
            'kanker' => $request->boolean('kanker'),
            'penyakit_ginjal' => $request->boolean('penyakit_ginjal'),
            'kelainan_darah' => $request->boolean('kelainan_darah'),
            'penyakit_lainnya' => $request->penyakit_lainnya,
            'pernah_operasi' => $request->boolean('pernah_operasi'),
            'detail_operasi' => $request->detail_operasi,
            'riwayat_kecelakaan' => $request->boolean('riwayat_kecelakaan'),
            'pernah_transfusi' => $request->boolean('pernah_transfusi'),
            'sedang_obat' => $request->boolean('sedang_obat'),
            'obat_yang_dikonsumsi' => $request->obat_yang_dikonsumsi,
            'sedang_hamil' => $request->boolean('sedang_hamil'),
            'sedang_menstruasi' => $request->boolean('sedang_menstruasi'),
            'pernah_donor_sebelumnya' => $request->boolean('pernah_donor_sebelumnya'),
            'keterangan_donor_sebelumnya' => $request->keterangan_donor_sebelumnya,
        ];

        $screening = new HealthScreening($screeningData);
        $lolos = $screening->evaluateEligibility();

        // Cek kuota hanya untuk yang lolos skrining
        $jam = $request->jam . ':00';
        if ($lolos) {
            $terisi = Appointment::where('lokasi', $request->lokasi)
                ->whereDate('tanggal', $request->tanggal)
                ->where('jam', $jam)
                ->where('status', '!=', 'cancelled')
                ->count();

            if ($terisi >= (int) config('donor.kuota_per_slot')) {
                return back()
                    ->with('error', 'Kuota untuk lokasi, tanggal, dan jam tersebut sudah penuh. Silakan pilih jam atau tanggal lain.')
                    ->withInput();
            }
        }

        try {
            DB::beginTransaction();

            $donor = Donor::create([
                'registration_code' => Donor::generateRegistrationCode(),
                'nama_lengkap' => $request->nama_lengkap,
                'nik' => $request->nik,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_telepon' => $request->no_telepon,
                'email' => $request->email,
                'golongan_darah' => $request->golongan_darah,
                'rhesus' => $request->rhesus,
                'alamat' => $request->alamat,
                'status' => 'pending',
            ]);

            $screening->donor_id = $donor->id;
            $screening->lolos_skrining = $lolos;
            $screening->catatan_skrining = $lolos
                ? 'Lolos skrining awal. Silakan datang sesuai jadwal untuk pemeriksaan fisik.'
                : 'Tidak lolos skrining awal. Mohon hubungi petugas PMI untuk informasi lebih lanjut.';
            $screening->save();

            if ($lolos) {
                Appointment::create([
                    'donor_id' => $donor->id,
                    'lokasi' => $request->lokasi,
                    'tanggal' => $request->tanggal,
                    'jam' => $jam,
                    'permintaan_khusus' => $request->permintaan_khusus,
                    'status' => 'scheduled',
                ]);
                $donor->update(['status' => 'approved']);
            } else {
                $donor->update(['status' => 'rejected']);
            }

            DB::commit();

            return redirect()->route('donor.ticket', $donor->registration_code)
                ->with('success', 'Registrasi berhasil!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function showTicket(string $code)
    {
        $donor = Donor::with(['healthScreening', 'appointments'])
            ->where('registration_code', $code)
            ->firstOrFail();

        return view('donor.ticket', compact('donor'));
    }

    // Pendonor memasukkan kode registrasi untuk melihat tiketnya lagi
    public function cekTiket(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode')));

        if ($kode === '') {
            return redirect()->route('home');
        }

        if (! Donor::where('registration_code', $kode)->exists()) {
            return redirect()->route('home')->with('error', 'Kode registrasi tidak ditemukan.');
        }

        return redirect()->route('donor.ticket', $kode);
    }
}
