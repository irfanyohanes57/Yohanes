@extends('layouts.front')
@section('title', $tempat->nama_tempat . ' — Kuliner Tangsel')

@section('content')
<section class="py-5">
    <div class="container">
        <a href="{{ route('home') }}#daftar" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>
        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="detail-foto"><img src="{{ $tempat->gambar_url }}" alt="Foto {{ $tempat->nama_tempat }}"></div>
            </div>
            <div class="col-lg-6">
                <span class="chip aktif mb-2">{{ $tempat->jenis_makanan }}</span>
                <h1 class="fw-bold mb-3">{{ $tempat->nama_tempat }}</h1>
                @if($tempat->deskripsi)<p class="text-secondary">{{ $tempat->deskripsi }}</p>@endif
                <div class="info-kotak mt-3">
                    <dl class="mb-0">
                        <dt>Alamat</dt><dd><i class="bi bi-geo-alt-fill text-success"></i> {{ $tempat->alamat }}</dd>
                        <dt>Jam operasional</dt><dd><i class="bi bi-clock-fill text-success"></i> {{ $tempat->jam_operasional }}</dd>
                        <dt>Kode tempat</dt><dd class="mb-0">#{{ str_pad($tempat->id_tempat, 3, '0', STR_PAD_LEFT) }}</dd>
                    </dl>
                </div>
                <a class="btn btn-kunyit mt-3" target="_blank" rel="noopener"
                   href="https://www.google.com/maps/search/?api=1&query={{ urlencode($tempat->nama_tempat . ' ' . $tempat->alamat) }}">
                    <i class="bi bi-map"></i> Buka di Google Maps
                </a>
            </div>
        </div>

        @if($serupa->isNotEmpty())
        <h2 class="fw-bold fs-4 mt-5 mb-3">Jenis yang sama: {{ $tempat->jenis_makanan }}</h2>
        <div class="row g-4">
            @foreach($serupa as $t)
            <div class="col-sm-6 col-lg-4">
                <article class="kartu">
                    <div class="foto"><img src="{{ $t->gambar_url }}" alt="Foto {{ $t->nama_tempat }}" loading="lazy"><span class="jenis">{{ $t->jenis_makanan }}</span></div>
                    <div class="isi">
                        <h3><a href="{{ route('tempat.show', $t) }}">{{ $t->nama_tempat }}</a></h3>
                        <div class="meta"><i class="bi bi-geo-alt-fill"></i><span>{{ $t->alamat }}</span></div>
                        <div class="meta"><i class="bi bi-clock-fill"></i><span>{{ $t->jam_operasional }}</span></div>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
