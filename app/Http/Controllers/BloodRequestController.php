<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BloodRequestController extends Controller
{
    public function showForm()
    {
        return view('request.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pemohon' => 'required|string|max:255',
            'institusi' => 'nullable|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'rhesus' => 'required|in:+,-',
            'jumlah_kantong' => 'required|integer|min:1|max:20',
            'tingkat_urgensi' => 'required|in:normal,urgent,emergency',
            'nama_pasien' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'rumah_sakit_tujuan' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $bloodRequest = BloodRequest::create([
            'kode_request' => BloodRequest::generateKodeRequest(),
            'nama_pemohon' => $request->nama_pemohon,
            'institusi' => $request->institusi,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'golongan_darah' => $request->golongan_darah,
            'rhesus' => $request->rhesus,
            'jumlah_kantong' => $request->jumlah_kantong,
            'tingkat_urgensi' => $request->tingkat_urgensi,
            'nama_pasien' => $request->nama_pasien,
            'keterangan' => $request->keterangan,
            'rumah_sakit_tujuan' => $request->rumah_sakit_tujuan,
            'status' => 'open',
        ]);

        return redirect()->route('request.success', $bloodRequest->kode_request)
            ->with('success', 'Permintaan darah berhasil dikirim.');
    }

    public function success(string $kode)
    {
        $permintaan = BloodRequest::where('kode_request', $kode)->firstOrFail();

        return view('request.success', ['permintaan' => $permintaan]);
    }

    // Halaman admin: daftar permintaan darah (yang darurat tampil paling atas)
    public function index()
    {
        $requests = BloodRequest::withCount('donationHistories')
            ->orderByRaw("CASE tingkat_urgensi WHEN 'emergency' THEN 1 WHEN 'urgent' THEN 2 ELSE 3 END")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('request.index', compact('requests'));
    }

    // Hanya admin: ubah status permintaan
    public function updateStatus(Request $request, BloodRequest $bloodRequest)
    {
        $data = $request->validate([
            'status' => 'required|in:open,partially_fulfilled,fulfilled,cancelled',
        ]);

        $bloodRequest->update(['status' => $data['status']]);

        return back()->with('success', 'Status permintaan ' . $bloodRequest->kode_request . ' diperbarui.');
    }
}
