<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Penulis;

class DataController extends Controller
{

    public function index()
    {
        $totalArtikel = Artikel::count();
        $totalPenulis = Penulis::count();

        // Contoh statistik bulanan (jumlah artikel per bulan di tahun berjalan)
        $tahun = now()->year;
        $statistikArtikel = Artikel::selectRaw('MONTH(tanggal_diposting) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_diposting', $tahun)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        return view('dashboard.index', compact('totalArtikel', 'totalPenulis', 'statistikArtikel', 'tahun'));
    }

    public function data()
    {
        return view('dashboard.data.index');
    }
}
