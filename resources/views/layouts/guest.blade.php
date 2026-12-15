<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TOBSIS') - Toba Wisata Insight</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root { --tobsis-biru: #07558A; --tobsis-biru-tua: #04345A; --tobsis-hijau: #1F9D6B; }
        body { font-family: 'Poppins', sans-serif; background: #F4F8FB; color: #1E2A38; }
        .btn-primary { background: #0D6EFD; border-color: #0D6EFD; }
        .guest-nav { background: #fff; box-shadow: 0 1px 0 rgba(0,0,0,.06); }
        .guest-nav .brand img { height: 42px; }
        .auth-wrap { min-height: calc(100vh - 70px); display: flex; align-items: center; }
        .auth-card { border: 0; border-radius: 16px; box-shadow: 0 10px 30px rgba(7,85,138,.08); }
        .auth-side { background: linear-gradient(160deg, var(--tobsis-biru-tua), var(--tobsis-biru)); color: #fff; border-radius: 16px 0 0 16px; }
        @media (max-width: 991.98px) { .auth-side { border-radius: 16px 16px 0 0; } }
        .form-label { font-weight: 500; font-size: .9rem; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="guest-nav py-2">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('beranda') }}" class="brand d-flex align-items-center gap-2 text-decoration-none">
            <img src="{{ asset('images/tobsis.png') }}" alt="Logo TOBSIS">
        </a>
        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-speedometer2 me-1"></i>Buka Aplikasi
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

@yield('content')

<footer class="py-4 text-center small text-muted">
    &copy; {{ date('Y') }} TOBSIS - Toba Wisata Insight &middot; Kelompok 10 D3 Teknologi Informasi, Institut Teknologi Del
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
