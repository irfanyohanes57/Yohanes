@extends('layouts.front')
@section('title', 'Kuliner Tangsel — cari tempat makan di Tangerang Selatan')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1>Lapar di Tangsel? Cari warungnya di sini.</h1>
                <p class="lead">Kumpulan tempat makan di Tangerang Selatan lengkap dengan alamat dan jam buka, supaya kamu tidak datang ke warung yang sudah tutup.</p>
                <form action="{{ route('home') }}" method="GET" class="cari" role="search">
                    @if($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, alamat, atau jenis makanan" aria-label="Cari tempat kuliner">
                    <button type="submit"><i class="bi bi-search"></i> Cari</button>
                </form>
            </div>
            <div class="col-lg-5">
                <aside class="papan" aria-label="Pilih jenis makanan">
                    <h2>Menu hari ini</h2>
                    <ul>
                        <li>
                            <a href="{{ route('home', array_filter(['q' => $q])) }}#daftar" class="{{ $jenis === '' ? 'aktif' : '' }}">
                                <span class="nama">Semua tempat</span><span class="titik"></span><span class="jml">{{ $totalSemua }}</span>
                            </a>
                        </li>
                        @foreach($daftarJenis as $j)
                        <li>
                            <a href="{{ route('home', array_filter(['q' => $q, 'jenis' => $j->jenis_makanan])) }}#daftar" class="{{ $jenis === $j->jenis_makanan ? 'aktif' : '' }}">
                                <span class="nama">{{ $j->jenis_makanan }}</span><span class="titik"></span><span class="jml">{{ $j->total }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </div>
</section>

<section class="bagian" id="daftar">
    <div class="container">
        <div class="kepala-daftar">
            <h2>
                @if($jenis) {{ $jenis }} @else Semua tempat makan @endif
                <span class="fs-6 fw-normal text-secondary">· {{ $tempat->count() }} tempat</span>
            </h2>
            @if($q || $jenis)
                <a class="chip aktif" href="{{ route('home') }}#daftar"><i class="bi bi-x-lg"></i> Hapus filter</a>
            @endif
        </div>

        @if($tempat->isEmpty())
            <div class="kosong">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2 mb-1 fw-semibold">Belum ada tempat yang cocok.</p>
                <p class="mb-0">Coba kata kunci lain atau pilih jenis makanan dari papan menu.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($tempat as $t)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <article class="kartu">
                        <div class="foto">
                            <img src="{{ $t->gambar_url }}" alt="Foto {{ $t->nama_tempat }}" loading="lazy">
                            <span class="jenis">{{ $t->jenis_makanan }}</span>
                        </div>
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
