<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Penulis;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil 3 artikel terbaru yang statusnya published
        $artikelTerbaru = Artikel::with(['penulis', 'kategori'])
            ->where('status', 'published')
            ->latest('tanggal_diposting')
            ->take(3)
            ->get();

        // Ambil semua kategori untuk ditampilkan
        $kategori = Kategori::withCount(['artikel' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        // Ambil 4 penulis dengan jumlah artikel mereka
        $penulis = Penulis::withCount(['artikel' => function ($query) {
            $query->where('status', 'published');
        }])
            ->orderByDesc('artikel_count')
            ->take(4)
            ->get();

        return view('landing.beranda.index', compact('artikelTerbaru', 'kategori', 'penulis'));
    }

    public function detail($slug)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Artikel terkait (kategori sama, exclude artikel ini)
        $artikelTerkait = Artikel::with(['penulis', 'kategori'])
            ->where('kategori_id', $artikel->kategori_id)
            ->where('id', '!=', $artikel->id)
            ->where('status', 'published')
            ->latest('tanggal_diposting')
            ->take(3)
            ->get();

        return view('landing.beranda.detail', compact('artikel', 'artikelTerkait'));
    }
}
