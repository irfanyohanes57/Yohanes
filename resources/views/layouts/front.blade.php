<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kuliner Tangsel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/front.css') }}" rel="stylesheet">
</head>
<body>
<header class="nav-kuliner">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="brand"><span class="logo"><i class="bi bi-egg-fried"></i></span>Kuliner Tangsel</a>
        <div class="d-flex align-items-center">
            <a href="{{ route('home') }}#daftar" class="link d-none d-sm-inline">Daftar tempat</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-kunyit ms-3">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-kunyit ms-3">Masuk admin</a>
            @endauth
        </div>
    </div>
</header>

@yield('content')

<footer class="situs">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>© {{ date('Y') }} Kuliner Tangsel · Ujian Akhir Semester Rekayasa Web, Sistem Informasi UNPAM</span>
        <a href="{{ route('login') }}">Kelola data</a>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
