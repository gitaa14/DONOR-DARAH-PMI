@extends('layouts.app')

@section('title', 'Permintaan Berhasil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow border-0 text-center">
            <div class="card-body p-5">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h3 class="mt-3">Permintaan Berhasil Dikirim</h3>
                <p class="text-muted">Kode permintaan Anda:</p>
                <h2 class="text-pmi">{{ $permintaan->kode_request }}</h2>
                <table class="table table-sm text-start mt-4 mx-auto" style="max-width:400px">
                    <tr><td>Golongan Darah</td><td><strong>{{ $permintaan->golongan_darah_lengkap }}</strong></td></tr>
                    <tr><td>Jumlah</td><td>{{ $permintaan->jumlah_kantong }} kantong</td></tr>
                    <tr><td>Urgensi</td><td>
                        @php
                            $u = ['normal'=>'secondary','urgent'=>'warning','emergency'=>'danger'];
                        @endphp
                        <span class="badge bg-{{ $u[$permintaan->tingkat_urgensi] }}">{{ strtoupper($permintaan->tingkat_urgensi) }}</span>
                    </td></tr>
                    @if($permintaan->nama_pasien)
                    <tr><td>Pasien</td><td>{{ $permintaan->nama_pasien }}</td></tr>
                    @endif
                </table>
                <a href="{{ route('home') }}" class="btn btn-pmi mt-3">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
