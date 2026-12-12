@extends('layouts.admin')
@section('title', 'Tambah Tempat Kuliner')
@section('crumb', 'Beranda / Data Tempat Kuliner / Tambah')

@section('content')
<div class="judul-halaman"><h1>Tambah tempat kuliner</h1></div>
<div class="panel">
    <form action="{{ route('admin.kuliner.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.kuliner._form')
    </form>
</div>
@endsection
