@extends('layouts.app')

@section('title', 'Detail Pendonor — ' . $donor->registration_code)

@section('content')
@php
    $jadwal = $donor->appointments->sortByDesc('id')->first();
    $statusJadwal = [
        'scheduled' => ['secondary', 'Terjadwal'],
        'checked_in' => ['info', 'Sudah check-in'],
        'completed' => ['success', 'Selesai'],
        'cancelled' => ['dark', 'Dibatalkan'],
        'no_show' => ['warning', 'Tidak hadir'],
    ];
    $statusDarah = [
        'collected' => 'Masuk stok',
        'processed' => 'Diproses',
        'distributed' => 'Disalurkan',
        'discarded' => 'Dibuang',
    ];
    $uji = ['belum' => 'Belum diuji', 'non_reaktif' => 'Non-reaktif (aman)', 'reaktif' => 'REAKTIF'];
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Detail Pendonor</h3>
    <a href="{{ route('admin.donors') }}" class="btn btn-outline-secondary btn-sm">&larr; Daftar Pendonor</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header card-header-pmi">Data Diri</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $donor->nama_lengkap }}</strong></p>
                <p class="mb-1 small text-muted">{{ $donor->registration_code }}</p>
                <hr>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td>NIK</td><td>{{ $donor->nik }}</td></tr>
                    <tr><td>Tgl Lahir</td><td>{{ $donor->tanggal_lahir->format('d/m/Y') }}</td></tr>
                    <tr><td>JK</td><td>{{ $donor->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><td>Gol. Darah</td><td><span class="badge bg-danger">{{ $donor->golongan_darah_lengkap }}</span></td></tr>
                    <tr><td>Telepon</td><td>{{ $donor->no_telepon }}</td></tr>
                    <tr><td>Email</td><td>{{ $donor->email ?? '-' }}</td></tr>
                    <tr><td>Status</td><td>{{ $donor->status }}</td></tr>
                </table>
                <div class="text-center mt-3">
                    <div class="d-inline-block border rounded p-1 bg-white">
                        @include('partials.qr', ['kode' => $donor->registration_code, 'size' => 120])
                    </div>
                </div>
            </div>
        </div>

        @if($jadwal)
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white">Jadwal Donor</div>
            <div class="card-body small">
                <p class="mb-1">{{ $jadwal->lokasi }}</p>
                <p class="mb-1">{{ $jadwal->tanggal->format('d M Y') }}, pukul {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}</p>
                @php [$warna, $label] = $statusJadwal[$jadwal->status] ?? ['secondary', $jadwal->status]; @endphp
                <p class="mb-1"><span class="badge bg-{{ $warna }}">{{ $label }}</span></p>
                @if($jadwal->permintaan_khusus)
                    <p class="mb-2"><strong>Permintaan khusus:</strong> {{ $jadwal->permintaan_khusus }}</p>
                @endif
                @if($jadwal->status === 'scheduled')
                    <form action="{{ route('admin.checkin') }}" method="POST">
                        @csrf
                        <input type="hidden" name="kode" value="{{ $donor->registration_code }}">
                        <button class="btn btn-sm btn-pmi">Check-in sekarang</button>
                    </form>
                @endif
            </div>
        </div>
        @endif

        @if($donor->healthScreening)
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white">Skrining Kesehatan</div>
            <div class="card-body small">
                <p>
                    Status:
                    @if($donor->healthScreening->lolos_skrining)
                        <span class="badge bg-success">Lolos</span>
                    @else
                        <span class="badge bg-danger">Tidak Lolos</span>
                    @endif
                </p>
                @if($donor->healthScreening->catatan_skrining)
                    <p class="text-muted mb-2">{{ $donor->healthScreening->catatan_skrining }}</p>
                @endif
                <div class="mb-2">
                    <strong class="d-block mb-1">Riwayat penyakit yang dilaporkan:</strong>
                    @php
                        $labels = \App\Models\HealthScreening::diseaseLabels();
                        $ada = false;
                    @endphp
                    <ul class="mb-0 ps-3">
                        @foreach($labels as $key => $label)
                            @if($donor->healthScreening->$key)
                                @php $ada = true; @endphp
                                <li>{{ $label }}</li>
                            @endif
                        @endforeach
                        @if($donor->healthScreening->penyakit_lainnya)
                            @php $ada = true; @endphp
                            <li>Lainnya: {{ $donor->healthScreening->penyakit_lainnya }}</li>
                        @endif
                        @if(!$ada)
                            <li class="text-muted">Tidak ada</li>
                        @endif
                    </ul>
                </div>
                <div class="row g-1 small text-muted">
                    <div class="col-12">Operasi: {{ $donor->healthScreening->pernah_operasi ? 'Ya' : 'Tidak' }}
                        @if($donor->healthScreening->detail_operasi) — {{ $donor->healthScreening->detail_operasi }} @endif
                    </div>
                    <div class="col-6">Transfusi: {{ $donor->healthScreening->pernah_transfusi ? 'Ya' : 'Tidak' }}</div>
                    <div class="col-6">Kecelakaan: {{ $donor->healthScreening->riwayat_kecelakaan ? 'Ya' : 'Tidak' }}</div>
                    <div class="col-12">Obat: {{ $donor->healthScreening->sedang_obat ? 'Ya' : 'Tidak' }}
                        @if($donor->healthScreening->obat_yang_dikonsumsi) — {{ $donor->healthScreening->obat_yang_dikonsumsi }} @endif
                    </div>
                    <div class="col-12">Pernah donor: {{ $donor->healthScreening->pernah_donor_sebelumnya ? 'Ya' : 'Tidak' }}
                        @if($donor->healthScreening->keterangan_donor_sebelumnya) — {{ $donor->healthScreening->keterangan_donor_sebelumnya }} @endif
                    </div>
                    @if($donor->jenis_kelamin === 'P')
                        <div class="col-6">Hamil: {{ $donor->healthScreening->sedang_hamil ? 'Ya' : 'Tidak' }}</div>
                        <div class="col-6">Menstruasi: {{ $donor->healthScreening->sedang_menstruasi ? 'Ya' : 'Tidak' }}</div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-8">
        {{-- Input Pemeriksaan Fisik --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Catat Pemeriksaan Fisik</div>
            <div class="card-body">
                <form action="{{ route('admin.donors.physical-exam', $donor->registration_code) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small">TD Sistolik</label>
                            <input type="number" step="0.1" name="tekanan_darah_sistolik" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">TD Diastolik</label>
                            <input type="number" step="0.1" name="tekanan_darah_diastolik" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">HB (g/dL)</label>
                            <input type="number" step="0.1" name="kadar_hb" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">BB (kg)</label>
                            <input type="number" name="berat_badan" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Nadi</label>
                            <input type="number" name="denyut_nadi" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Suhu (&deg;C)</label>
                            <input type="number" step="0.1" name="suhu_tubuh" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Petugas</label>
                            <input type="text" name="petugas" class="form-control form-control-sm" value="{{ auth()->user()->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Catatan</label>
                            <input type="text" name="catatan" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-pmi btn-sm">Simpan Pemeriksaan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Riwayat Pemeriksaan --}}
        @if($donor->physicalExams->isNotEmpty())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white">Riwayat Pemeriksaan Fisik</div>
            <ul class="list-group list-group-flush">
                @foreach($donor->physicalExams->sortByDesc('id') as $ex)
                <li class="list-group-item small">
                    {{ $ex->created_at->format('d/m/Y H:i') }} &mdash;
                    TD {{ $ex->tekanan_darah_sistolik + 0 }}/{{ $ex->tekanan_darah_diastolik + 0 }},
                    HB {{ $ex->kadar_hb }}, BB {{ $ex->berat_badan }} kg
                    @if($ex->lolos_pemeriksaan)
                        <span class="badge bg-success">Lolos</span>
                    @else
                        <span class="badge bg-danger">Tidak Lolos</span>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Catat Donor --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Catat Hasil Donor &amp; Penyaluran</div>
            <div class="card-body">
                <form action="{{ route('admin.donors.donation', $donor->registration_code) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small">Tanggal Donor</label>
                            <input type="date" name="tanggal_donor" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control form-control-sm" value="{{ $jadwal->lokasi ?? '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Volume (ml)</label>
                            <input type="number" name="volume_ml" class="form-control form-control-sm" value="350" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Hasil uji saring darah</label>
                            <select name="hasil_uji_saring" class="form-select form-select-sm" required>
                                @foreach($uji as $nilai => $label)
                                    <option value="{{ $nilai }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Untuk permintaan darah (golongan sama)</label>
                            <select name="blood_request_id" class="form-select form-select-sm">
                                <option value="">-- Masuk stok dulu / tidak ada --</option>
                                @foreach($openRequests as $rq)
                                    <option value="{{ $rq->id }}">{{ $rq->kode_request }} &mdash; {{ $rq->institusi ?? $rq->nama_pemohon }} ({{ $rq->jumlah_kantong }} kantong)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Ditujukan untuk (pasien)</label>
                            <input type="text" name="ditujukan_untuk" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">RS Tujuan (kosongkan jika masuk stok)</label>
                            <input type="text" name="rumah_sakit_tujuan" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Catatan</label>
                            <input type="text" name="catatan" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success btn-sm">Simpan Riwayat Donor</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Riwayat Donor --}}
        @if($donor->donationHistories->isNotEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">Riwayat Pendonoran</div>
            <ul class="list-group list-group-flush">
                @foreach($donor->donationHistories->sortByDesc('id') as $h)
                <li class="list-group-item">
                    <strong>{{ $h->tanggal_donor->format('d M Y') }}</strong> &mdash; {{ $h->lokasi }} ({{ $h->volume_ml }} ml)
                    <span class="badge bg-secondary">{{ $statusDarah[$h->status] ?? $h->status }}</span>
                    <br>
                    <small class="text-muted">
                        Uji saring: {{ $uji[$h->hasil_uji_saring] ?? $h->hasil_uji_saring }}
                        @if($h->rumah_sakit_tujuan)
                            &middot; Disalurkan ke: {{ $h->rumah_sakit_tujuan }}
                        @endif
                        @if($h->ditujukan_untuk)
                            &middot; Untuk pasien: {{ $h->ditujukan_untuk }}
                        @endif
                    </small>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
@endsection
