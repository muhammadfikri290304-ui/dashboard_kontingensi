<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlbumPeta;
use Illuminate\Support\Facades\Storage;
use App\Models\Ancaman;

class AlbumPetaController extends Controller
{
    public function index()
    {
        $albumPetas = AlbumPeta::with('ancaman')->get();
        return view('album_peta.index', compact('albumPetas'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();
        return view('album_peta.create', compact('ancamans')); // ✅ hapus $ancaman_id
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_peta'     => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'gambar'         => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_upload' => 'nullable|date',
            'ancaman_id'     => 'required|exists:ancamans,id',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('album-peta', 'public');
        }

        AlbumPeta::create($validated);

        return redirect()->route('album-peta.index')
            ->with('success', 'Album Peta berhasil ditambahkan');
    }

    public function show($id)
    {
        $albumPeta = AlbumPeta::findOrFail($id);
        return view('album_peta.show', compact('albumPeta')); // ✅ harus return view
    }

    public function edit($id)
    {
        $albumPeta = AlbumPeta::findOrFail($id);
        $ancamans  = Ancaman::all();
        return view('album_peta.edit', compact('albumPeta', 'ancamans'));
    }

    public function update(Request $request, $id) // ✅ hapus $ancaman_id
    {
        $validated = $request->validate([
            'judul_peta'     => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'gambar'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_upload' => 'nullable|date',
            'ancaman_id'     => 'required|exists:ancamans,id',
        ]);

        $albumPeta = AlbumPeta::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($albumPeta->gambar) {
                Storage::disk('public')->delete($albumPeta->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('album-peta', 'public');
        }

        $albumPeta->update($validated);

        return redirect()->route('album-peta.index')
            ->with('success', 'Album Peta berhasil diupdate');
    }

    public function destroy($id)
    {
        $albumPeta = AlbumPeta::findOrFail($id);

        if ($albumPeta->gambar) {
            Storage::disk('public')->delete($albumPeta->gambar);
        }

        $albumPeta->delete();

        return redirect()->route('album-peta.index') // ✅ pakai - bukan _
            ->with('success', 'Album Peta berhasil dihapus');
    }
}