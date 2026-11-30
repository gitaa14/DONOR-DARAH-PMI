@extends('layouts.app')

@section('title', 'Permintaan Kebutuhan Darah')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0">
            <div class="card-header card-header-pmi py-3">
                <h4 class="mb-0"><i class="bi bi-hospital"></i> Formulir Permintaan Darah</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-muted">Formulir ini untuk rumah sakit atau pihak yang membutuhkan stok darah tertentu (termasuk permintaan darurat).</p>
                <form action="{{ route('request.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Pemohon <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pemohon" class="form-control" value="{{ old('nama_pemohon') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Institusi / Rumah Sakit</label>
                            <input type="text" name="institusi" class="form-control" value="{{ old('institusi') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Golongan Darah <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="golongan_darah" class="form-select" required>
                                    <option value="">--</option>
                                    @foreach(['A','B','AB','O'] as $g)
                                        <option value="{{ $g }}" {{ old('golongan_darah') == $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                                <select name="rhesus" class="form-select" style="max-width:70px" required>
                                    <option value="+">+</option>
                                    <option value="-">-</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Kantong <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_kantong" class="form-control" value="{{ old('jumlah_kantong', 1) }}" min="1" max="20" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tingkat Urgensi <span class="text-danger">*</span></label>
                            <select name="tingkat_urgensi" class="form-select" required>
                                <option value="normal" {{ old('tingkat_urgensi') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="urgent" {{ old('tingkat_urgensi') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                <option value="emergency" {{ old('tingkat_urgensi') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Pasien (jika ditujukan khusus)</label>
                            <input type="text" name="nama_pasien" class="form-control" value="{{ old('nama_pasien') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rumah Sakit Tujuan</label>
                            <input type="text" name="rumah_sakit_tujuan" class="form-control" value="{{ old('rumah_sakit_tujuan') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-pmi btn-lg">
                            <i class="bi bi-send"></i> Kirim Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
