@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="mb-0"><i class="bi bi-speedometer2"></i> Dashboard PMI</h3>
    <div>
        <a href="{{ route('admin.donors') }}" class="btn btn-outline-secondary btn-sm">Data Pendonor</a>
        <a href="{{ route('admin.requests') }}" class="btn btn-outline-danger btn-sm">Permintaan Darah</a>
    </div>
</div>

{{-- Check-in dengan kode tiket / scan QR --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('admin.checkin') }}" method="POST" class="row g-2 align-items-center">
            @csrf
            <div class="col-md-auto fw-semibold"><i class="bi bi-qr-code-scan text-pmi"></i> Check-in pendonor</div>
            <div class="col-md-5">
                <input type="text" name="kode" class="form-control" placeholder="Ketik atau scan kode tiket (PMI-XXXXXXXX)" required>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-pmi">Check-in</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-pmi">{{ $stats['total_donors'] }}</div>
            <div class="small text-muted mt-1">Total Pendonor</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-success">{{ $stats['approved'] }}</div>
            <div class="small text-muted mt-1">Disetujui</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-primary">{{ $stats['today_appointments'] }}</div>
            <div class="small text-muted mt-1">Jadwal Hari Ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-danger">{{ $stats['emergency_requests'] }}</div>
            <div class="small text-muted mt-1">Permintaan Darurat</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Pendonor Terbaru</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Gol.</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $map = ['pending' => 'secondary', 'approved' => 'success', 'rejected' => 'danger', 'donated' => 'primary'];
                        @endphp
                        @forelse($recentDonors as $d)
                        <tr>
                            <td><code>{{ $d->registration_code }}</code></td>
                            <td>{{ $d->nama_lengkap }}</td>
                            <td><span class="badge bg-danger">{{ $d->golongan_darah_lengkap }}</span></td>
                            <td><span class="badge bg-{{ $map[$d->status] ?? 'secondary' }}">{{ $d->status }}</span></td>
                            <td><a href="{{ route('admin.donors.show', $d->registration_code) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold text-danger">
                <i class="bi bi-exclamation-octagon"></i> Permintaan Urgent / Emergency
            </div>
            <ul class="list-group list-group-flush">
                @forelse($urgentRequests as $r)
                <li class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $r->golongan_darah_lengkap }} &times; {{ $r->jumlah_kantong }}</strong>
                        <span class="badge bg-{{ $r->tingkat_urgensi == 'emergency' ? 'danger' : 'warning' }}">{{ $r->tingkat_urgensi }}</span>
                    </div>
                    <small class="text-muted">{{ $r->institusi ?? $r->nama_pemohon }}@if($r->nama_pasien) — {{ $r->nama_pasien }}@endif</small>
                </li>
                @empty
                <li class="list-group-item text-muted text-center">Tidak ada permintaan darurat</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-droplet-half text-pmi"></i> Stok Darah (belum disalurkan)</div>
            <ul class="list-group list-group-flush">
                @forelse($stok as $s)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="badge bg-danger fs-6">{{ $s->golongan_darah }}{{ $s->rhesus }}</span>
                    <span>{{ $s->total }} kantong <small class="text-muted">({{ $s->volume }} ml)</small></span>
                </li>
                @empty
                <li class="list-group-item text-muted text-center">Belum ada stok</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-truck text-pmi"></i> Penyaluran Darah Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse($penyaluran as $p)
                <li class="list-group-item">
                    <span class="badge bg-danger">{{ $p->golongan_darah }}{{ $p->rhesus }}</span>
                    {{ $p->volume_ml }} ml &rarr; <strong>{{ $p->rumah_sakit_tujuan }}</strong>
                    @if($p->ditujukan_untuk)<small class="text-muted">(pasien: {{ $p->ditujukan_untuk }})</small>@endif
                    <br><small class="text-muted">{{ $p->tanggal_donor->format('d M Y') }} &middot; pendonor {{ $p->donor->nama_lengkap }}</small>
                </li>
                @empty
                <li class="list-group-item text-muted text-center">Belum ada darah yang disalurkan</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Data pendonor yang sudah selesai donor --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard2-pulse text-pmi"></i> Data Pemeriksaan &amp; Riwayat Donor (yang sudah donor)</span>
        <a href="{{ route('admin.donors', ['status' => 'donated']) }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Pendonor</th>
                    <th>Gol.</th>
                    <th>Volume</th>
                    <th>Uji Saring</th>
                    <th>Status Darah</th>
                    <th>Lokasi</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $ujiLabel = ['belum' => 'Belum', 'non_reaktif' => 'Non-reaktif', 'reaktif' => 'Reaktif'];
                    $statusLabel = [
                        'collected' => 'Terkumpul',
                        'processed' => 'Diproses',
                        'distributed' => 'Disalurkan',
                        'discarded' => 'Dibuang',
                    ];
                @endphp
                @forelse($riwayatDonorSelesai as $h)
                <tr>
                    <td>{{ $h->tanggal_donor->format('d M Y') }}</td>
                    <td>
                        <strong>{{ $h->donor->nama_lengkap ?? '-' }}</strong>
                        <br><small class="text-muted"><code>{{ $h->donor->registration_code ?? '' }}</code></small>
                    </td>
                    <td><span class="badge bg-danger">{{ $h->golongan_darah }}{{ $h->rhesus }}</span></td>
                    <td>{{ $h->volume_ml }} ml</td>
                    <td>
                        @if($h->hasil_uji_saring === 'non_reaktif')
                            <span class="badge bg-success">{{ $ujiLabel[$h->hasil_uji_saring] }}</span>
                        @elseif($h->hasil_uji_saring === 'reaktif')
                            <span class="badge bg-danger">{{ $ujiLabel[$h->hasil_uji_saring] }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $ujiLabel[$h->hasil_uji_saring] ?? $h->hasil_uji_saring }}</span>
                        @endif
                    </td>
                    <td>{{ $statusLabel[$h->status] ?? $h->status }}</td>
                    <td class="small">{{ $h->lokasi }}</td>
                    <td>
                        @if($h->donor)
                        <a href="{{ route('admin.donors.show', $h->donor->registration_code) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-3">
                        Belum ada data donor selesai. Setelah check-in, isi Pemeriksaan Fisik lalu Catat Hasil Donor di halaman detail.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
