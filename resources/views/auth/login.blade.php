@extends('layouts.app')

@section('title', 'Masuk Petugas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width: 72px; height: 72px; background: var(--pmi-soft);">
                <i class="bi bi-shield-lock-fill text-pmi fs-2"></i>
            </div>
            <h4 class="fw-bold mb-1">Masuk Petugas / Admin</h4>
            <p class="text-muted small mb-0">Kelola data pendonor dan permintaan darah</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-3">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" name="email" class="form-control border-start-0 rounded-end-3"
                                   value="{{ old('email') }}" required autofocus placeholder="email@pmi.test">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-3">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" name="password" class="form-control border-start-0 rounded-end-3"
                                   required placeholder="••••••••">
                        </div>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-pmi btn-lg">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 mt-3" style="background: #f8fafc;">
            <div class="card-body py-3 px-4">
                <p class="text-muted small mb-2 fw-semibold">Akun demo:</p>
                <div class="d-flex flex-column gap-1 small">
                    <div><code class="text-pmi">admin@pmi.test</code> / <code>admin123</code></div>
                    <div><code class="text-pmi">petugas@pmi.test</code> / <code>petugas123</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
