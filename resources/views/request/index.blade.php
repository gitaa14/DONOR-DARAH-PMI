@extends('layouts.app')

@section('title', 'Daftar Permintaan Darah')

@section('content')
@php
    $urgensiWarna = ['normal' => 'secondary', 'urgent' => 'warning', 'emergency' => 'danger'];
    $statusLabel = [
        'open' => 'Terbuka',
        'partially_fulfilled' => 'Terpenuhi sebagian',
        'fulfilled' => 'Terpenuhi',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Permintaan Kebutuhan Darah</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">&larr; Dashboard</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pemohon / Institusi</th>
                    <th>Gol.</th>
                    <th>Kantong</th>
                    <th>Urgensi</th>
                    <th>Pasien / RS Tujuan</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $r)
                <tr>
                    <td><code>{{ $r->kode_request }}</code></td>
                    <td>
                        {{ $r->nama_pemohon }}
                        @if($r->institusi)<br><small class="text-muted">{{ $r->institusi }}</small>@endif
                        <br><small class="text-muted">{{ $r->no_telepon }}</small>
                    </td>
                    <td><span class="badge bg-danger">{{ $r->golongan_darah_lengkap }}</span></td>
                    <td>{{ $r->donation_histories_count }} / {{ $r->jumlah_kantong }}</td>
                    <td><span class="badge bg-{{ $urgensiWarna[$r->tingkat_urgensi] ?? 'secondary' }}">{{ $r->tingkat_urgensi }}</span></td>
                    <td>
                        {{ $r->nama_pasien ?? '-' }}
                        @if($r->rumah_sakit_tujuan)<br><small class="text-muted">{{ $r->rumah_sakit_tujuan }}</small>@endif
                    </td>
                    <td>
                        @if(auth()->user()->isAdmin())
                            <form action="{{ route('admin.requests.status', $r->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="min-width:150px">
                                    @foreach($statusLabel as $nilai => $label)
                                        <option value="{{ $nilai }}" {{ $r->status === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-secondary">Simpan</button>
                            </form>
                        @else
                            {{ $statusLabel[$r->status] ?? $r->status }}
                        @endif
                    </td>
                    <td class="small">{{ $r->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada permintaan darah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $requests->links() }}</div>
</div>
@endsection
