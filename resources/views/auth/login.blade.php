<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — EcoPulse SDG 11</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-white">
<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">
        <!-- Kolom Kiri: Visual SDG 11 -->
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white login-hero">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white text-success rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                    <i class="bi bi-globe-asia-australia fs-5"></i>
                </div>
                <span class="fw-bold fs-5">EcoPulse <span class="badge bg-warning text-dark ms-1">SDG 11</span></span>
            </div>

            <div class="my-auto" style="max-width: 480px; z-index: 1;">
                <span class="badge rounded-pill bg-white bg-opacity-10 text-warning px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-stars me-1"></i> Sustainable Cities & Communities
                </span>
                <h1 class="display-6 fw-bold text-white mb-3">Akselerasi Pemulihan Lingkungan & Ruang Terbuka Hijau.</h1>
                <p class="text-white text-opacity-75 mb-4">
                    Platform terintegrasi untuk pelaporan insiden kebersihan warga, penugasan armada berbasis SLA, dan audit dampak ekologis secara transparan.
                </p>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold text-warning fs-5">Target 11.6</div>
                            <small class="text-white text-opacity-75">Pengelolaan limbah kota & titik sampah liar terukur.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold text-warning fs-5">Target 11.7</div>
                            <small class="text-white text-opacity-75">Pemantauan & pemulihan kualitas Ruang Terbuka Hijau.</small>
                        </div>
                    </div>
                </div>
            </div>

            <small class="text-white text-opacity-50">© 2026 EcoPulse Full Stack Project — Tim 4 Anggota</small>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5 bg-light">
            <div class="w-100" style="max-width: 430px;">
                <div class="card-modern p-4 p-md-5">
                    <div class="mb-4">
                        <h3 class="fw-bold mb-1">Selamat Datang</h3>
                        <p class="text-muted small mb-0">Masuk menggunakan akun peran untuk mengelola alur SDG 11.</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 py-2 small rounded-3">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="emailInput" name="email" value="{{ old('email', 'admin@ecopulse.id') }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" id="passInput" name="password" value="password" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-eco w-100 py-2">
                            Masuk ke Dashboard <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold text-muted">Akun Demo 4 Anggota</span>
                            <span class="code-pill" style="font-size:0.7rem;">pass: password</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-secondary w-100 text-start rounded-3" onclick="fillLogin('admin@ecopulse.id')">
                                    <span class="fw-bold text-success d-block" style="font-size:0.75rem;">01. Admin Zona</span>
                                    <span class="text-muted" style="font-size:0.7rem;">admin@ecopulse.id</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-secondary w-100 text-start rounded-3" onclick="fillLogin('warga@ecopulse.id')">
                                    <span class="fw-bold text-primary d-block" style="font-size:0.75rem;">02. Warga Pelapor</span>
                                    <span class="text-muted" style="font-size:0.7rem;">warga@ecopulse.id</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-secondary w-100 text-start rounded-3" onclick="fillLogin('koordinator@ecopulse.id')">
                                    <span class="fw-bold text-warning d-block" style="font-size:0.75rem;">03. Koordinator</span>
                                    <span class="text-muted" style="font-size:0.7rem;">koordinator@ecopulse.id</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-secondary w-100 text-start rounded-3" onclick="fillLogin('petugas@ecopulse.id')">
                                    <span class="fw-bold text-dark d-block" style="font-size:0.75rem;">04. Petugas</span>
                                    <span class="text-muted" style="font-size:0.7rem;">petugas@ecopulse.id</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function fillLogin(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passInput').value = 'password';
}
</script>
</body>
</html>