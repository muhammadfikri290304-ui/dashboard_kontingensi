<?php

namespace App\Http\Controllers;

use App\Models\TitikEvakuasi;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class TitikEvakuasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $titikEvakuasi = TitikEvakuasi::with('ancaman.bencana')->get();

    return view('titik_evakuasi.index', compact('titikEvakuasi'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ancamans = Ancaman::all();

        return view('titik_evakuasi.create', compact('ancamans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_tempat' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|integer',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        TitikEvakuasi::create([
            'ancaman_id' => $request->ancaman_id,
            'nama_tempat' => $request->nama_tempat,
            'kapasitas' => $request->kapasitas,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('titik-evakuasi.index')
            ->with('success', 'Data titik evakuasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
public function show($ancaman_id)
{
    $titikEvakuasi = TitikEvakuasi::where('ancaman_id', $ancaman_id)->get();

    return view('titik_evakuasi.show', compact('titikEvakuasi', 'ancaman_id'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TitikEvakuasi $titikEvakuasi)
    {
        $ancamans = Ancaman::all();

        return view('titik_evakuasi.edit', compact('titikEvakuasi', 'ancamans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TitikEvakuasi $titikEvakuasi)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_tempat' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|integer',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $titikEvakuasi->update([
            'ancaman_id' => $request->ancaman_id,
            'nama_tempat' => $request->nama_tempat,
            'kapasitas' => $request->kapasitas,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('titik-evakuasi.index')
            ->with('success', 'Data titik evakuasi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TitikEvakuasi $titikEvakuasi)
    {
        $titikEvakuasi->delete();

        return redirect()
            ->route('titik-evakuasi.index')
            ->with('success', 'Data titik evakuasi berhasil dihapus');
    }
}
