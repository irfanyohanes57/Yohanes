@extends('layouts.admin')
@section('title', 'Dashboard')
@section('crumb', 'Beranda / Dashboard')

@section('content')
<div class="judul-halaman">
    <h1>Halo, {{ auth()->user()->name }}</h1>
    <a href="{{ route('admin.kuliner.create') }}" class="btn btn-utama"><i class="bi bi-plus-lg"></i> Tambah tempat</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6 col-xl-4">
        <div class="panel stat"><div class="ikon" style="background:#E3F1EC;color:var(--daun)"><i class="bi bi-shop"></i></div>
            <div><div class="angka">{{ $total }}</div><small>Total tempat kuliner</small></div></div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="panel stat"><div class="ikon" style="background:#FFF1D2;color:#9a6a00"><i class="bi bi-tags"></i></div>
            <div><div class="angka">{{ $jumlahJenis }}</div><small>Jenis makanan</small></div></div>
    </div>
    <div class="col-xl-4">
        <div class="panel stat"><div class="ikon" style="background:#FBE3DF;color:var(--sambal)"><i class="bi bi-file-earmark-pdf"></i></div>
            <div><a href="{{ route('admin.kuliner.pdf') }}" class="fw-bold text-decoration-none">Unduh laporan PDF</a><br><small>Semua data tempat kuliner</small></div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <h5 class="fw-bold mb-3">Tempat per jenis makanan</h5>
            @php $maks = max(1, $perJenis->max('total') ?? 1); @endphp
            @forelse($perJenis as $j)
                <div class="batang">
                    <span class="text-truncate">{{ $j->jenis_makanan }}</span>
                    <div class="jalur"><div class="isi" style="width: {{ ($j->total / $maks) * 100 }}%"></div></div>
                    <strong>{{ $j->total }}</strong>
                </div>
            @empty
                <p class="text-secondary mb-0">Belum ada data. Tambahkan tempat kuliner pertama.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Terakhir ditambahkan</h5>
                <a href="{{ route('admin.kuliner.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>
            @forelse($terbaru as $t)
                <div class="d-flex align-items-center gap-3 py-2 border-top">
                    <img class="thumb" src="{{ $t->gambar_url }}" alt="">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $t->nama_tempat }}</div>
                        <small class="text-secondary">{{ $t->alamat }}</small>
                    </div>
                    <span class="badge-jenis small">{{ $t->jenis_makanan }}</span>
                </div>
            @empty
                <p class="text-secondary mb-0">Belum ada data.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
