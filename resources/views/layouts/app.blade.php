<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Registrasi Donor Darah PMI')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --pmi-red: #e30613;
            --pmi-dark: #b80510;
            --pmi-light: #fff1f2;
            --pmi-soft: #fee2e2;
            --pmi-gradient: linear-gradient(135deg, #e30613 0%, #ff4d4d 50%, #ff6b6b 100%);
            --pmi-gradient-dark: linear-gradient(135deg, #b80510 0%, #e30613 100%);
            --shadow-soft: 0 4px 20px rgba(227, 6, 19, 0.08);
            --shadow-card: 0 8px 30px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 12px 40px rgba(227, 6, 19, 0.15);
            --radius: 16px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar */
        .navbar {
            background: var(--pmi-gradient) !important;
            padding: 0.85rem 0;
            box-shadow: 0 4px 20px rgba(227, 6, 19, 0.25);
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.02em;
            font-size: 1.25rem;
        }
        .navbar-brand i {
            background: rgba(255,255,255,0.2);
            padding: 6px 8px;
            border-radius: 10px;
            margin-right: 6px;
        }
        .nav-link {
            font-weight: 500;
            border-radius: 10px;
            padding: 0.45rem 0.9rem !important;
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
        }

        /* Buttons */
        .btn-pmi {
            background: var(--pmi-gradient);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.65rem 1.4rem;
            box-shadow: 0 4px 14px rgba(227, 6, 19, 0.3);
            transition: all 0.25s ease;
        }
        .btn-pmi:hover {
            background: var(--pmi-gradient-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(227, 6, 19, 0.4);
        }
        .btn-pmi:active { transform: translateY(0); }

        .btn-outline-danger {
            border-width: 2px;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.6rem 1.3rem;
            transition: all 0.25s ease;
        }
        .btn-outline-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(227, 6, 19, 0.2);
        }

        /* Cards */
        .card {
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .card:hover {
            box-shadow: var(--shadow-hover);
        }
        .card-header-pmi {
            background: var(--pmi-gradient);
            color: white;
            border: none;
            font-weight: 600;
        }

        /* Feature / Stat cards */
        .feature-card {
            background: #fff;
            border-radius: var(--radius);
            padding: 1.75rem;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: transparent;
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: var(--pmi-soft);
            color: var(--pmi-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .feature-card:hover .feature-icon {
            background: var(--pmi-red);
            color: #fff;
            transform: scale(1.08);
        }

        .stat-card {
            background: #fff;
            border-radius: var(--radius);
            padding: 1.25rem;
            text-align: center;
            border: 1px solid #f1f5f9;
            transition: all 0.25s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-soft);
        }
        .stat-value {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.03em;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, #fff5f5 0%, #fff 50%, #fef2f2 100%);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(227,6,19,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .text-pmi { color: var(--pmi-red) !important; }
        .bg-pmi { background-color: var(--pmi-red) !important; }
        .border-pmi { border-color: var(--pmi-red) !important; }

        /* Form */
        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 0.65rem 1rem;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--pmi-red);
            box-shadow: 0 0 0 3px rgba(227, 6, 19, 0.12);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        /* Alert */
        .alert {
            border-radius: 12px;
            border: none;
        }
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        /* Table */
        .table {
            --bs-table-hover-bg: #fef2f2;
        }
        .table thead th {
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
            border-bottom-width: 1px;
        }

        /* Badge */
        .badge {
            font-weight: 600;
            padding: 0.4em 0.75em;
            border-radius: 8px;
        }

        /* Step indicator */
        .step-indicator .step {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            background: #e2e8f0;
            color: #64748b;
            transition: all 0.2s;
        }
        .step-indicator .step.active {
            background: var(--pmi-red);
            color: white;
            box-shadow: 0 4px 12px rgba(227, 6, 19, 0.35);
        }
        .step-indicator .step.done {
            background: #10b981;
            color: white;
        }

        /* Footer */
        footer {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #94a3b8;
            padding: 2rem 0 !important;
        }
        footer p { color: #cbd5e1; }
        footer small { color: #64748b; }

        /* Utilities */
        .rounded-4 { border-radius: 16px !important; }
        .shadow-soft { box-shadow: var(--shadow-soft); }

        /* Ticket style */
        .ticket-card {
            background: linear-gradient(145deg, #fff 0%, #fff5f5 100%);
            border: 2px dashed var(--pmi-red);
            border-radius: 20px;
        }

        /* Smooth page */
        main {
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .hero-section { padding: 1.75rem 1.25rem; }
            .stat-value { font-size: 1.5rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-droplet-fill"></i> PMI Donor Darah
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto ms-lg-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="bi bi-house me-1"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('donor.register') }}"><i class="bi bi-person-plus me-1"></i> Daftar Donor</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('request.create') }}"><i class="bi bi-hospital me-1"></i> Permintaan Darah</a></li>
                </ul>
                <ul class="navbar-nav align-items-lg-center gap-1">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link text-white-50">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar ({{ auth()->user()->name }})
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Petugas
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali isian Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $pesan)
                            <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="mt-auto">
        <div class="container text-center">
            <div class="mb-2">
                <i class="bi bi-droplet-fill text-danger fs-4"></i>
            </div>
            <p class="mb-1 fw-medium">&copy; {{ date('Y') }} Palang Merah Indonesia — Sistem Registrasi Donor Darah</p>
            <small>Aplikasi demonstrasi untuk keperluan edukasi &amp; pengembangan.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
