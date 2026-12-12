<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoPulse SDG 11 — @yield('title', 'Kota Berkelanjutan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-glass sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-globe-asia-australia"></i></span>
            <span>EcoPulse <span class="badge rounded-pill" style="background:#fef3c7;color:#b45309;font-size:0.7rem;">SDG 11</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto my-2 my-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-pill-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill-link {{ request()->routeIs('eco-zones.*') ? 'active' : '' }}" href="{{ route('eco-zones.index') }}">
                        <span class="step-chip">01</span> Zona & RTH
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill-link {{ request()->routeIs('environmental-reports.*') ? 'active' : '' }}" href="{{ route('environmental-reports.index') }}">
                        <span class="step-chip">02</span> Laporan Warga
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill-link {{ request()->routeIs('cleanup-tasks.*') ? 'active' : '' }}" href="{{ route('cleanup-tasks.index') }}">
                        <span class="step-chip">03</span> Penugasan SLA
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-pill-link {{ request()->routeIs('restoration-logs.*') ? 'active' : '' }}" href="{{ route('restoration-logs.index') }}">
                        <span class="step-chip">04</span> Audit Pemulihan
                    </a>
                </li>
            </ul>

            @auth
            <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0 border-top border-lg-0">
                <div class="d-flex align-items-center gap-2 bg-light px-2 py-1 rounded-pill border">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width:28px;height:28px;font-size:0.75rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="lh-1 pe-1">
                        <div class="fw-semibold" style="font-size:0.78rem;">{{ Str::limit(auth()->user()->name, 18) }}</div>
                        <span class="text-success fw-bold" style="font-size:0.65rem;">{{ strtoupper(auth()->user()->role) }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between auto-dismiss-alert">
            <div><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between auto-dismiss-alert">
            <div><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3">
            <div class="fw-semibold mb-1"><i class="bi bi-x-circle-fill me-1"></i> Periksa kembali isian formulir:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        document.querySelectorAll('.auto-dismiss-alert').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        });
    }, 4500);
</script>
</body>
</html>