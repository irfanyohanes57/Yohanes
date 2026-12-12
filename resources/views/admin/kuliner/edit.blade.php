@extends('layouts.admin')
@section('title', 'Edit Tempat Kuliner')
@section('crumb', 'Beranda / Data Tempat Kuliner / Edit')

@section('content')
<div class="judul-halaman"><h1>Edit tempat kuliner</h1></div>
<div class="panel">
    <form action="{{ route('admin.kuliner.update', $tempat) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.kuliner._form')
    </form>
</div>
@endsection
