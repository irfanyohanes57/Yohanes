<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;

class DashboardController extends Controller
{
    public function index()
    {
        $total = TempatKuliner::count();
        $perJenis = TempatKuliner::selectRaw('jenis_makanan, COUNT(*) as total')
            ->groupBy('jenis_makanan')
            ->orderByDesc('total')
            ->get();
        $terbaru = TempatKuliner::orderByDesc('id_tempat')->limit(5)->get();

        return view('admin.dashboard', [
            'total' => $total,
            'jumlahJenis' => $perJenis->count(),
            'perJenis' => $perJenis,
            'terbaru' => $terbaru,
        ]);
    }
}
