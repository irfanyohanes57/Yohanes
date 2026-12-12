@php $edit = isset($tempat); @endphp

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Data belum bisa disimpan.</strong> Periksa isian berikut:
        <ul class="mb-0 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="mb-3">
            <label for="nama_tempat" class="form-label">Nama tempat <span class="text-danger">*</span></label>
            <input type="text" id="nama_tempat" name="nama_tempat" class="form-control @error('nama_tempat') is-invalid @enderror"
                   value="{{ old('nama_tempat', $tempat->nama_tempat ?? '') }}" placeholder="Contoh: Soto Betawi Haji Mansur">
            @error('nama_tempat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="jenis_makanan" class="form-label">Jenis makanan <span class="text-danger">*</span></label>
            <input type="text" id="jenis_makanan" name="jenis_makanan" list="daftar-jenis" class="form-control @error('jenis_makanan') is-invalid @enderror"
                   value="{{ old('jenis_makanan', $tempat->jenis_makanan ?? '') }}" placeholder="Contoh: Soto, Bakso, Seafood">
            <datalist id="daftar-jenis">@foreach($jenisList as $j)<option value="{{ $j }}">@endforeach</datalist>
            @error('jenis_makanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror"
                      placeholder="Jalan, nomor, kecamatan">{{ old('alamat', $tempat->alamat ?? '') }}</textarea>
            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="jam_operasional" class="form-label">Jam operasional <span class="text-danger">*</span></label>
            <input type="text" id="jam_operasional" name="jam_operasional" class="form-control @error('jam_operasional') is-invalid @enderror"
                   value="{{ old('jam_operasional', $tempat->jam_operasional ?? '') }}" placeholder="Contoh: Setiap hari, 08.00 – 21.00 WIB">
            @error('jam_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi <small class="text-secondary fw-normal">(opsional)</small></label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                      placeholder="Menu andalan atau keunikan tempat ini">{{ old('deskripsi', $tempat->deskripsi ?? '') }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="col-lg-5">
        <label for="gambar" class="form-label">Gambar @unless($edit)<span class="text-danger">*</span>@endunless</label>
        <img id="preview" class="preview-gambar mb-2 d-block" src="{{ $edit ? $tempat->gambar_url : asset('images/placeholder.svg') }}" alt="Pratinjau gambar">
        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.@if($edit) Kosongkan bila tidak ingin mengganti gambar.@endif</div>
    </div>
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-utama px-4"><i class="bi bi-check-lg"></i> Simpan</button>
    <a href="{{ route('admin.kuliner.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('gambar').addEventListener('change', function () {
    const f = this.files[0];
    if (f) document.getElementById('preview').src = URL.createObjectURL(f);
});
</script>
@endpush
