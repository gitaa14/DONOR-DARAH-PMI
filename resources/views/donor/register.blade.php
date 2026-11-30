@extends('layouts.app')

@section('title', 'Formulir Registrasi Pendonor')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow border-0">
            <div class="card-header card-header-pmi py-3">
                <h4 class="mb-0"><i class="bi bi-person-vcard"></i> Formulir Registrasi Donor Darah PMI</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('donor.store') }}" method="POST" id="formDonor">
                    @csrf

                    {{-- SECTION 1: Data Diri --}}
                    <h5 class="text-pmi border-bottom pb-2 mb-3">
                        <span class="badge bg-pmi me-2">1</span> Data Diri Pendonor
                    </h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap') }}" required>
                            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik') }}" maxlength="16" pattern="\d{16}" required>
                            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir') }}" required>
                            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required id="jk">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                                <select name="rhesus" class="form-select" style="max-width:80px" required>
                                    <option value="+" {{ old('rhesus', '+') == '+' ? 'selected' : '' }}>+</option>
                                    <option value="-" {{ old('rhesus') == '-' ? 'selected' : '' }}>-</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
                        </div>
                    </div>

                    {{-- SECTION 2: Skrining --}}
                    <h5 class="text-pmi border-bottom pb-2 mb-3">
                        <span class="badge bg-pmi me-2">2</span> Skrining Riwayat Kesehatan
                    </h5>
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Apakah Anda memiliki riwayat penyakit berikut?</label>
                            <div class="row">
                                @php
                                    $penyakit = [
                                        'hipertensi' => 'Hipertensi (Darah Tinggi)',
                                        'diabetes' => 'Diabetes Melitus',
                                        'riwayat_stroke' => 'Riwayat Stroke',
                                        'penyakit_jantung' => 'Penyakit Jantung',
                                        'hepatitis' => 'Hepatitis (B/C)',
                                        'hiv_aids' => 'HIV/AIDS',
                                        'asma' => 'Asma / Penyakit Paru',
                                        'epilepsi' => 'Epilepsi / Kejang',
                                        'tbc' => 'TBC (Tuberkulosis)',
                                        'malaria' => 'Malaria',
                                        'kanker' => 'Kanker / Tumor Ganas',
                                        'penyakit_ginjal' => 'Penyakit Ginjal',
                                        'kelainan_darah' => 'Kelainan Darah (Thalassemia, Hemofilia, dll)',
                                    ];
                                @endphp
                                @foreach($penyakit as $key => $label)
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1"
                                               id="{{ $key }}" {{ old($key) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $key }}">{{ $label }}</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-2">
                                <label class="form-label">Penyakit lainnya (jika ada)</label>
                                <input type="text" name="penyakit_lainnya" class="form-control" value="{{ old('penyakit_lainnya') }}">
                            </div>
                        </div>

                        <div class="col-12"><hr></div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Apakah Anda pernah menjalani operasi / menerima transfusi darah?</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="pernah_operasi" value="1" id="pernah_operasi"
                                       {{ old('pernah_operasi') ? 'checked' : '' }}>
                                <label class="form-check-label" for="pernah_operasi">Pernah menjalani operasi</label>
                            </div>
                            <input type="text" name="detail_operasi" class="form-control form-control-sm mb-2"
                                   placeholder="Keterangan operasi (opsional)" value="{{ old('detail_operasi') }}">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="pernah_transfusi" value="1" id="pernah_transfusi"
                                       {{ old('pernah_transfusi') ? 'checked' : '' }}>
                                <label class="form-check-label" for="pernah_transfusi">Pernah menerima transfusi darah</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="riwayat_kecelakaan" value="1" id="riwayat_kecelakaan"
                                       {{ old('riwayat_kecelakaan') ? 'checked' : '' }}>
                                <label class="form-check-label" for="riwayat_kecelakaan">Riwayat kecelakaan berat</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Apakah Anda mengonsumsi obat-obatan?</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="sedang_obat" value="1" id="sedang_obat"
                                       {{ old('sedang_obat') ? 'checked' : '' }}>
                                <label class="form-check-label" for="sedang_obat">Sedang / pernah mengonsumsi obat-obatan</label>
                            </div>
                            <input type="text" name="obat_yang_dikonsumsi" class="form-control form-control-sm mb-3"
                                   placeholder="Tuliskan nama obat (jika ada)" value="{{ old('obat_yang_dikonsumsi') }}">

                            <label class="form-label fw-semibold">Apakah Anda pernah donor darah sebelumnya?</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="pernah_donor_sebelumnya" value="1" id="pernah_donor"
                                       {{ old('pernah_donor_sebelumnya') ? 'checked' : '' }}>
                                <label class="form-check-label" for="pernah_donor">Pernah donor darah sebelumnya</label>
                            </div>
                            <input type="text" name="keterangan_donor_sebelumnya" class="form-control form-control-sm"
                                   placeholder="Keterangan (misal: 2x di PMI, tahun 2024, dll)"
                                   value="{{ old('keterangan_donor_sebelumnya') }}">
                        </div>

                        <div class="col-md-6" id="wanitaFields" style="display:none;">
                            <hr class="d-md-none">
                            <label class="form-label fw-semibold">Khusus wanita</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="sedang_hamil" value="1" id="sedang_hamil"
                                       {{ old('sedang_hamil') ? 'checked' : '' }}>
                                <label class="form-check-label" for="sedang_hamil">Sedang hamil / menyusui</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sedang_menstruasi" value="1" id="sedang_menstruasi"
                                       {{ old('sedang_menstruasi') ? 'checked' : '' }}>
                                <label class="form-check-label" for="sedang_menstruasi">Sedang menstruasi</label>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 3: Jadwal --}}
                    <h5 class="text-pmi border-bottom pb-2 mb-3">
                        <span class="badge bg-pmi me-2">3</span> Penjadwalan Kedatangan
                    </h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Lokasi Donor <span class="text-danger">*</span></label>
                            <select name="lokasi" class="form-select" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($lokasiList as $lok)
                                    <option value="{{ $lok }}" {{ old('lokasi') == $lok ? 'selected' : '' }}>{{ $lok }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}"
                                   min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Jam <span class="text-danger">*</span></label>
                            <select name="jam" class="form-select" required>
                                <option value="">--</option>
                                @foreach($jamList as $j)
                                    <option value="{{ $j }}" {{ old('jam') == $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Permintaan Khusus (opsional)</label>
                        <textarea name="permintaan_khusus" class="form-control" rows="2" maxlength="500"
                                  placeholder="Contoh: ingin donor untuk keluarga/pasien tertentu, butuh kursi roda, dll.">{{ old('permintaan_khusus') }}</textarea>
                    </div>

                    <div class="alert alert-warning small">
                        <i class="bi bi-exclamation-triangle"></i>
                        Dengan mengirim formulir ini, saya menyatakan data yang diisi adalah benar dan bersedia mengikuti prosedur donor darah PMI.
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-pmi btn-lg">
                            <i class="bi bi-send"></i> Kirim Registrasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const jk = document.getElementById('jk');
    const wanitaFields = document.getElementById('wanitaFields');
    function toggleWanita() {
        wanitaFields.style.display = jk.value === 'P' ? 'block' : 'none';
    }
    jk.addEventListener('change', toggleWanita);
    toggleWanita();
</script>
@endpush
