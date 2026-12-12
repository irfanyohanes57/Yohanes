<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Kuliner Tangsel</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/front.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
    <section class="login-kiri">
        <a href="{{ route('home') }}" class="brand text-white text-decoration-none d-flex align-items-center gap-2 fw-bold fs-5 judul">
            <span class="logo" style="width:34px;height:34px;border-radius:10px;background:var(--kunyit);color:var(--tinta);display:grid;place-items:center"><i class="bi bi-egg-fried"></i></span>
            Kuliner Tangsel
        </a>
        <div>
            <h1>Kelola data tempat makan.</h1>
            <p class="mt-3" style="color:#bcd2cd;max-width:42ch">Tambah warung baru, perbarui jam buka, dan cetak laporan PDF dari satu tempat.</p>
        </div>
        <small style="color:#8fb0a9">Rekayasa Web · Sistem Informasi · Universitas Pamulang</small>
    </section>

    <section class="login-kanan">
        <div class="login-kartu">
            <h2 class="judul mb-1">Masuk</h2>
            <p class="text-secondary mb-4">Gunakan akun admin untuk mengelola data.</p>

            <form method="POST" action="{{ route('login.process') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control form-control-lg @error('username') is-invalid @enderror" autofocus autocomplete="username">
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror" autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-kunyit btn-lg w-100" type="submit">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="d-inline-block mt-4 text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
        </div>
    </section>
</div>
</body>
</html>
