@extends('layouts.app')

@section('title', 'Tiket Registrasi — ' . $donor->registration_code)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header card-header-pmi text-center py-4">
                <div class="mb-2">
                    <i class="bi bi-ticket-perforated fs-1"></i>
                </div>
                <h3 class="mb-1 fw-bold">Tiket Registrasi Donor Darah</h3>
                <p class="mb-0 opacity-75">Palang Merah Indonesia</p>
            </div>
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="text-muted" width="150">Kode Registrasi</td>
                                <td><strong class="fs-4 text-pmi">{{ $donor->registration_code }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nama</td>
                                <td><strong>{{ $donor->nama_lengkap }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">NIK</td>
                                <td>{{ $donor->nik }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Golongan Darah</td>
                                <td><span class="badge bg-danger fs-6 px-3">{{ $donor->golongan_darah_lengkap }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td>
                                    @php
                                        $statusMap = [
                                            'pending' => ['secondary', 'Menunggu'],
                                            'approved' => ['success', 'Disetujui'],
                                            'rejected' => ['danger', 'Ditolak'],
                                            'donated' => ['primary', 'Sudah Donor'],
                                            'cancelled' => ['dark', 'Dibatalkan'],
                                        ];
                                        [$cls, $label] = $statusMap[$donor->status] ?? ['secondary', $donor->status];
                                    @endphp
                                    <span class="badge bg-{{ $cls }}">{{ $label }}</span>
                                </td>
                            </tr>
                            @if($donor->appointments->isNotEmpty())
                            @php $apt = $donor->appointments->first(); @endphp
                            <tr>
                                <td class="text-muted">Lokasi</td>
                                <td>{{ $apt->lokasi }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jadwal</td>
                                <td>
                                    <i class="bi bi-calendar3 text-pmi me-1"></i>
                                    {{ $apt->tanggal->format('d M Y') }} pukul {{ \Carbon\Carbon::parse($apt->jam)->format('H:i') }}
                                </td>
                            </tr>
                            @if($apt->permintaan_khusus)
                            <tr>
                                <td class="text-muted">Permintaan Khusus</td>
                                <td>{{ $apt->permintaan_khusus }}</td>
                            </tr>
                            @endif
                            @endif
                        </table>
                    </div>
                    <div class="col-md-5 text-center">
                        <div class="d-inline-block border rounded-4 p-3 bg-white shadow-sm">
                            @include('partials.qr', ['kode' => $donor->registration_code, 'size' => 180])
                        </div>
                        <p class="small text-muted mt-2 mb-0">
                            <i class="bi bi-qr-code-scan me-1"></i> Scan untuk verifikasi
                        </p>
                    </div>
                </div>

                @if($donor->healthScreening)
                <hr class="my-4">
                <div class="alert {{ $donor->healthScreening->lolos_skrining ? 'alert-success' : 'alert-danger' }} mb-0 d-flex align-items-start gap-2">
                    <i class="bi {{ $donor->healthScreening->lolos_skrining ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} fs-5 mt-1"></i>
                    <div>
                        <strong>Hasil Skrining Awal:</strong><br>
                        {{ $donor->healthScreening->catatan_skrining }}
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i> Simpan atau screenshot tiket ini.
                </small>
                <div class="d-flex gap-2">
                    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-printer me-1"></i> Cetak
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-pmi btn-sm">
                        <i class="bi bi-house me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
