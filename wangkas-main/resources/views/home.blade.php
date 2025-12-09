<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Sandikta - Sistem Informasi</title>
    {{-- Menggunakan CSS Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            /* Background sama dengan halaman login */
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%), url('https://smk.sandikta.sch.id/wp-content/uploads/2019/07/bg-slider.jpg');
            background-blend-mode: overlay;
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
        }
        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 3rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
            border-top: 5px solid #0061f2;
        }
        .logo-img {
            height: 100px;
            margin-bottom: 1.5rem;
        }
        .btn-custom {
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            display: block;
            width: 100%;
            margin-bottom: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-login {
            background-color: #0061f2;
            color: white;
            border: none;
        }
        .btn-login:hover {
            background-color: #004bbd;
            color: white;
            transform: translateY(-2px);
        }
        .btn-ppdb {
            background-color: transparent;
            color: #0061f2;
            border: 2px solid #0061f2;
        }
        .btn-ppdb:hover {
            background-color: #0061f2;
            color: white;
        }
    </style>
</head>
<body>

    <div class="hero-card">
        {{-- Logo --}}
<img src="{{ asset('img/logo-SMK-sandikta-PNG.png') }}" alt="Logo SMK Sandikta" class="logo-img">
        <h3 class="fw-bold mb-1">SMK SANDIKTA</h3>
        <p class="text-muted mb-4">Portal Sistem Informasi Akademik</p>

        {{-- Tombol Login ke Sistem Laravel --}}
        <a href="{{ route('login') }}" class="btn-custom btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sistem (Login)
        </a>

        {{-- Tombol ke Website PPDB (Link Luar) --}}
        <a href="https://ppdb.sandikta.sch.id/" target="_blank" class="btn-custom btn-ppdb">
            <i class="bi bi-globe me-2"></i> Pendaftaran (PPDB)
        </a>

        <div class="mt-4 pt-3 border-top">
            <small class="text-muted">
                &copy; {{ date('Y') }} Yayasan Pendidikan Kita
            </small>
        </div>
    </div>

</body>
</html>