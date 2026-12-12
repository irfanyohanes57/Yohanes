<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Kuliner Tangsel</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand"><span class="logo"><i class="bi bi-egg-fried"></i></span>Kuliner Tangsel</a>
    <div class="label">Menu</div>
    <nav>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a href="{{ route('admin.kuliner.index') }}" class="{{ request()->routeIs('admin.kuliner.*') ? 'aktif' : '' }}"><i class="bi bi-shop"></i> Data Tempat Kuliner</a>
        <a href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat situs publik</a>
    </nav>
    <div class="bawah">
        <div class="mb-2"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</div>
        <form action="{{ route('logout') }}" method="POST">@csrf
            <button class="btn btn-sm btn-outline-light w-100" type="submit"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </div>
</aside>

<div class="utama">
    <div class="topbar">
        <button class="btn btn-light menu-toggle" type="button" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
        <span class="crumb ms-2">@yield('crumb', 'Beranda')</span>
        <span class="ms-auto crumb d-none d-sm-inline">Yohanes</span>
    </div>
    <main class="konten">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="px-4 py-3 text-secondary small border-top bg-white d-flex justify-content-between">
        <span>© {{ date('Y') }} Prodi Sistem Informasi</span><span>Universitas Pamulang</span>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('menuToggle')?.addEventListener('click', () => document.getElementById('sidebar').classList.toggle('buka'));
// Konfirmasi hapus
document.addEventListener('submit', function (e) {
    const form = e.target.closest('.form-hapus');
    if (!form || form.dataset.ok) return;
    e.preventDefault();
    Swal.fire({
        title: 'Hapus data ini?',
        text: form.dataset.nama || '',
        icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal', confirmButtonColor: '#D9432F'
    }).then(r => { if (r.isConfirmed) { form.dataset.ok = 1; form.submit(); } });
});
</script>
@stack('scripts')
</body>
</html>