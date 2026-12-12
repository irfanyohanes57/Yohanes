<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = trim((string) $request->query('jenis', ''));

        $tempat = TempatKuliner::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_tempat', 'like', "%{$q}%")
                      ->orWhere('alamat', 'like', "%{$q}%")
                      ->orWhere('jenis_makanan', 'like', "%{$q}%");
                });
            })
            ->when($jenis !== '', fn ($query) => $query->where('jenis_makanan', $jenis))
            ->orderByDesc('id_tempat')
            ->get();

        // Daftar jenis makanan + jumlahnya (untuk "papan menu" di hero)
        $daftarJenis = TempatKuliner::selectRaw('jenis_makanan, COUNT(*) as total')
            ->groupBy('jenis_makanan')
            ->orderBy('jenis_makanan')
            ->get();

        $totalSemua = TempatKuliner::count();

        return view('front.index', compact('tempat', 'daftarJenis', 'totalSemua', 'q', 'jenis'));
    }

    public function show(TempatKuliner $tempat)
    {
        $serupa = TempatKuliner::where('jenis_makanan', $tempat->jenis_makanan)
            ->where('id_tempat', '!=', $tempat->id_tempat)
            ->limit(3)
            ->get();

        return view('front.show', compact('tempat', 'serupa'));
    }
}
