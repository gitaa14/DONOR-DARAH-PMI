@extends('layouts.app')

@section('title', 'Beranda — Donor Darah PMI')

@section('content')
{{-- Hero Section --}}
<div class="hero-section mb-5">
    <div class="row align-items-center">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <span class="badge bg-danger bg-opacity-10 text-pmi px-3 py-2 mb-3 rounded-pill">
                <i class="bi bi-heart-fill me-1"></i> Palang Merah Indonesia
            </span>
            <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.03em; line-height: 1.15;">
                Satu Tetes Darah,<br>
                <span class="text-pmi">Sejuta Harapan</span>
            </h1>
            <p class="lead text-secondary mb-4" style="max-width: 520px;">
                Daftar online sebagai pendonor, isi skrining kesehatan, pilih jadwal, dan dapatkan tiket digital dengan QR Code dalam hitungan menit.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('donor.register') }}" class="btn btn-pmi btn-lg px-4">
                    <i class="bi bi-person-plus-fill me-2"></i> Daftar Jadi Pendonor
                </a>
                <a href="{{ route('request.create') }}" class="btn btn-outline-danger btn-lg px-4">
                    <i class="bi bi-hospital me-2"></i> Ajukan Permintaan Darah
                </a>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <div class="position-relative d-inline-block">
                <div class="rounded-4 p-5" style="background: linear-gradient(145deg, #fff 0%, #fef2f2 100%); box-shadow: 0 20px 50px rgba(227,6,19,0.12);">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 120px; height: 120px; background: linear-gradient(135deg, #fee2e2, #fecaca);">
                        <i class="bi bi-droplet-fill text-pmi" style="font-size: 3.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Donor Darah</h5>
                    <p class="text-muted mb-0 small">Menyelamatkan nyawa bersama</p>
                </div>
                {{-- Floating badges --}}
                <div class="position-absolute top-0 start-0 translate-middle-y bg-white rounded-3 shadow-sm px-3 py-2 d-none d-md-block" style="margin-left: -10px;">
                    <small class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i> Cepat &amp; Mudah</small>
                </div>
                <div class="position-absolute bottom-0 end-0 translate-middle-y bg-white rounded-3 shadow-sm px-3 py-2 d-none d-md-block" style="margin-right: -10px;">
                    <small class="text-pmi fw-semibold"><i class="bi bi-qr-code me-1"></i> Tiket Digital</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Feature Cards --}}
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>
            <h5 class="fw-bold mb-2">Formulir Data Diri</h5>
            <p class="text-muted small mb-0">Isi data pribadi, NIK, golongan darah, dan kontak aktif dengan mudah dan aman.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="bi bi-heart-pulse"></i>
            </div>
            <h5 class="fw-bold mb-2">Skrining Kesehatan</h5>
            <p class="text-muted small mb-0">Riwayat penyakit kronis, tindakan medis, dan status kesehatan terkini dinilai otomatis.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
            <h5 class="fw-bold mb-2">Jadwal &amp; Tiket QR</h5>
            <p class="text-muted small mb-0">Pilih lokasi &amp; waktu, lalu dapatkan kode registrasi digital siap di-scan.</p>
        </div>
    </div>
</div>

{{-- Cek Tiket --}}
<div class="card border-0 shadow-sm mb-5 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-1 d-none d-md-flex align-items-center justify-content-center" style="background: var(--pmi-gradient);">
            <i class="bi bi-qr-code text-white fs-2"></i>
        </div>
        <div class="col-md-11">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-ticket-perforated text-pmi me-1 d-md-none"></i>
                    Sudah mendaftar? Lihat tiket Anda
                </h6>
                <form action="{{ route('donor.check') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-sm-8 col-md-7">
                        <input type="text" name="kode" class="form-control form-control-lg"
                               placeholder="Masukkan kode registrasi, contoh: PMI-1A2B3C4D" required>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-pmi btn-lg">
                            <i class="bi bi-search me-1"></i> Lihat Tiket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Syarat Donor --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 48px; height: 48px; background: var(--pmi-soft);">
                <i class="bi bi-info-circle-fill text-pmi fs-5"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-2">Syarat Umum Donor Darah</h6>
                <div class="row g-2">
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2 small text-secondary">
                            <i class="bi bi-check2-circle text-success"></i> Usia 17–65 tahun
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2 small text-secondary">
                            <i class="bi bi-check2-circle text-success"></i> Berat badan minimal 45 kg
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2 small text-secondary">
                            <i class="bi bi-check2-circle text-success"></i> Sehat jasmani &amp; rohani
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2 small text-secondary">
                            <i class="bi bi-check2-circle text-success"></i> Tekanan darah normal
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2 small text-secondary">
                            <i class="bi bi-check2-circle text-success"></i> Hb min. 12,5 g/dL (♀) / 13,0 (♂)
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center gap-2 small text-secondary">
                            <i class="bi bi-check2-circle text-success"></i> Interval min. 2 bulan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
