@extends('layouts.admin')
@section('title', $tempat->nama_tempat)
@section('crumb', 'Beranda / Data Tempat Kuliner / Detail')

@section('content')
<div class="judul-halaman">
    <h1>{{ $tempat->nama_tempat }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.kuliner.edit', $tempat) }}" class="btn btn-success"><i class="bi bi-pencil-square"></i> Edit</a>
        <a href="{{ route('admin.kuliner.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
<div class="panel">
    <div class="row g-4">
        <div class="col-lg-5"><img class="preview-gambar" style="max-width:100%" src="{{ $tempat->gambar_url }}" alt="Foto {{ $tempat->nama_tempat }}"></div>
        <div class="col-lg-7">
            <table class="table">
                <tr><th style="width:11rem">ID Tempat</th><td>{{ $tempat->id_tempat }}</td></tr>
                <tr><th>Nama Tempat</th><td>{{ $tempat->nama_tempat }}</td></tr>
                <tr><th>Alamat</th><td>{{ $tempat->alamat }}</td></tr>
                <tr><th>Jenis Makanan</th><td><span class="badge-jenis">{{ $tempat->jenis_makanan }}</span></td></tr>
                <tr><th>Jam Operasional</th><td>{{ $tempat->jam_operasional }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $tempat->deskripsi ?: '-' }}</td></tr>
                <tr><th>Dibuat</th><td>{{ $tempat->created_at?->translatedFormat('d F Y H:i') }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
