<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $query = Artikel::with(['penulis', 'kategori'])
            ->where('status', 'published');

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                    ->orWhere('ringkasan', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Ambil artikel dengan pagination
        $artikel = $query->latest('tanggal_diposting')->paginate(9);

        // Ambil semua kategori untuk filter
        $kategori = Kategori::withCount('artikel')->get();

        return view('landing.artikel.index', compact('artikel', 'kategori'));
    }
}
