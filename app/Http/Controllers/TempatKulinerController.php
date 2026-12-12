<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TempatKulinerController extends Controller
{
    // Daftar data (DataTables)
    public function index()
    {
        $items = TempatKuliner::orderByDesc('id_tempat')->get();
        return view('admin.kuliner.index', compact('items'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.kuliner.create', ['jenisList' => $this->jenisList()]);
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());

        $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        TempatKuliner::create($data);

        return redirect()->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil ditambahkan.');
    }

    // Detail
    public function show(TempatKuliner $tempat)
    {
        return view('admin.kuliner.show', compact('tempat'));
    }

    // Form edit
    public function edit(TempatKuliner $tempat)
    {
        return view('admin.kuliner.edit', [
            'tempat' => $tempat,
            'jenisList' => $this->jenisList(),
        ]);
    }

    // Simpan perubahan
    public function update(Request $request, TempatKuliner $tempat)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($tempat->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $tempat->update($data);

        return redirect()->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil diperbarui.');
    }

    // Hapus
    public function destroy(TempatKuliner $tempat)
    {
        $this->hapusGambar($tempat->gambar);
        $tempat->delete();

        return redirect()->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil dihapus.');
    }

    // Export laporan PDF (dibuka di browser, tidak langsung download)
    public function exportPdf()
    {
        $items = TempatKuliner::orderBy('id_tempat')->get();

        $pdf = Pdf::loadView('admin.kuliner.pdf', [
            'items' => $items,
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-tempat-kuliner.pdf');
    }

    // ---------- helper ----------
    private function rules(bool $gambarWajib): array
    {
        return [
            'nama_tempat' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'jenis_makanan' => ['required', 'string', 'max:60'],
            'jam_operasional' => ['required', 'string', 'max:80'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_tempat.required' => 'Nama tempat wajib diisi.',
            'nama_tempat.max' => 'Nama tempat maksimal 100 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
            'jenis_makanan.required' => 'Jenis makanan wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'gambar.required' => 'Gambar wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ];
    }

    private function jenisList()
    {
        return TempatKuliner::select('jenis_makanan')->distinct()->orderBy('jenis_makanan')->pluck('jenis_makanan');
    }

    private function simpanGambar($file): string
    {
        $nama = Str::uuid() . '.' . $file->extension();
        $file->move(public_path('uploads/kuliner'), $nama);
        return 'uploads/kuliner/' . $nama;
    }

    private function hapusGambar(?string $path): void
    {
        // Hanya hapus file hasil upload, bukan gambar contoh bawaan
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}