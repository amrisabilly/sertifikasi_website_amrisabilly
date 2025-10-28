<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Penulis;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penulis = Penulis::all();
        return view('dashboard.penulis.index', compact('penulis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.penulis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penulis' => 'required|unique:table_penulis,nama_penulis',
            'foto_penulis' => 'required|image|mimes:jpeg,png,jpg|max:500',
        ]);

        $data = [
            'nama_penulis' => $validated['nama_penulis'],
        ];

        if ($request->hasFile('foto_penulis')) {
            $file = $request->file('foto_penulis');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('penulis', $filename, 'public');
            $data['foto_penulis'] = $filename;
        }

        Penulis::create($data);

        return redirect()->route('dashboard.penulis.index')->with('success', 'Penulis berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $penulis = Penulis::findOrFail($id);
        return view('dashboard.penulis.edit', compact('penulis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $penulis = Penulis::findOrFail($id);

        $validated = $request->validate([
            'nama_penulis' => 'required|unique:table_penulis,nama_penulis,' . $penulis->id,
            'foto_penulis' => 'nullable|image|mimes:jpeg,png,jpg|max:500',
        ]);

        $data = [
            'nama_penulis' => $validated['nama_penulis'],
        ];

        if ($request->hasFile('foto_penulis')) {
            $file = $request->file('foto_penulis');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('penulis', $filename, 'public');
            $data['foto_penulis'] = $filename;
        }

        $penulis->update($data);

        return redirect()->route('dashboard.penulis.index')->with('success', 'Penulis berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $penulis = Penulis::findOrFail($id);
        $penulis->delete();

        return redirect()->route('dashboard.penulis.index')->with('success', 'Penulis berhasil dihapus!');
    }
}
