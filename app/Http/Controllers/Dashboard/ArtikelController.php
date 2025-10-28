<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Penulis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ArtikelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->get();
        return view('dashboard.artikel.index', compact('artikel'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        $penulis = Penulis::all();
        return view('dashboard.artikel.create', compact('kategori', 'penulis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|unique:table_artikel,judul',
            'slug' => 'required',
            'excerpt' => 'required',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:500',
            'kategori_id' => 'required',
            'penulis_id' => 'required',
            'status' => 'required',
            'tags' => 'nullable',
        ]);

        // slug unik
        $slug = $validated['slug'];
        $originalSlug = $slug;
        $i = 1;
        while (\App\Models\Artikel::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i;
            $i++;
        }

        // Upload thumbnail
        $filename = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('artikel', $filename, 'public');
        }


        Artikel::create([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'ringkasan' => $validated['excerpt'],
            'content' => $validated['content'],
            'sampul' => $filename,
            'kategori_id' => $validated['kategori_id'],
            'penulis_id' => $validated['penulis_id'],
            'status' => $validated['status'],
            'tags' => $validated['tags'] ?? null,
            'tanggal_diposting' => in_array($validated['status'], ['published', 'scheduled']) ? now() : null,
        ]);

        return redirect()->route('dashboard.artikel.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);
        return view('dashboard.artikel.show', compact('artikel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        $kategori = Kategori::all();
        $penulis = Penulis::all();
        return view('dashboard.artikel.edit', compact('artikel', 'kategori', 'penulis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $artikel = Artikel::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|unique:table_artikel,judul,' . $artikel->id,
            'slug' => 'required' . $artikel->id,
            'excerpt' => 'required',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:500',
            'kategori_id' => 'required',
            'penulis_id' => 'required',
            'status' => 'required',
            'tags' => 'nullable',
        ]);

        // Upload thumbnail jika ada file baru
        $filename = $artikel->sampul;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('artikel', $filename, 'public');
        }

        $artikel->update([
            'judul' => $validated['judul'],
            'slug' => $validated['slug'],
            'ringkasan' => $validated['excerpt'],
            'content' => $validated['content'],
            'sampul' => $filename,
            'kategori_id' => $validated['kategori_id'],
            'penulis_id' => $validated['penulis_id'],
            'status' => $validated['status'],
            'tags' => $validated['tags'] ?? null,
            'tanggal_diposting' => in_array($validated['status'], ['published', 'scheduled']) ? now() : null,
        ]);

        return redirect()->route('dashboard.artikel.index')->with('success', 'Artikel berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        // Hapus file thumbnail jika ada
        if ($artikel->sampul && Storage::disk('public')->exists('artikel/' . $artikel->sampul)) {
            Storage::disk('public')->delete('artikel/' . $artikel->sampul);
        }

        $artikel->delete();

        return redirect()->route('dashboard.artikel.index')->with('success', 'Artikel berhasil dihapus!');
    }
}
