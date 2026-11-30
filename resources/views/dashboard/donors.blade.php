@extends('layouts.app')

@section('title', 'Data Pendonor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Data Pendonor</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / NIK / kode..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            @foreach(['pending','approved','rejected','donated','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="golongan_darah" class="form-select">
            <option value="">Semua Gol.</option>
            @foreach(['A','B','AB','O'] as $g)
                <option value="{{ $g }}" {{ request('golongan_darah') == $g ? 'selected' : '' }}>{{ $g }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-pmi w-100">Filter</button>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Gol.</th>
                    <th>JK</th>
                    <th>Status</th>
                    <th>Skrining</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($donors as $d)
                <tr>
                    <td><code>{{ $d->registration_code }}</code></td>
                    <td>{{ $d->nama_lengkap }}</td>
                    <td>{{ $d->nik }}</td>
                    <td><span class="badge bg-danger">{{ $d->golongan_darah_lengkap }}</span></td>
                    <td>{{ $d->jenis_kelamin }}</td>
                    <td>{{ $d->status }}</td>
                    <td>
                        @if($d->healthScreening)
                            @if($d->healthScreening->lolos_skrining)
                                <span class="badge bg-success">Lolos</span>
                            @else
                                <span class="badge bg-danger">Tidak</span>
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td><a href="{{ route('admin.donors.show', $d->registration_code) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $donors->withQueryString()->links() }}</div>
</div>
@endsection
