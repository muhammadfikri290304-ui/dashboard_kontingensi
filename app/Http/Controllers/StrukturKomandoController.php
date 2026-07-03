<?php

namespace App\Http\Controllers;

use App\Models\StrukturKomando;
use App\Models\Ancaman;
use App\Models\TugasFungsi;
use Illuminate\Http\Request;

class StrukturKomandoController extends Controller
{
    public function index()
    {
        $data = StrukturKomando::with('ancaman')->latest()->get();
        return view('struktur_komando.index', compact('data'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();
        return view('struktur_komando.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id'        => 'required',
            'nama_bidang'       => 'required|string|max:255',
            'tugas.*.judul'     => 'nullable|string|max:255',
            'tugas.*.deskripsi' => 'nullable|string',
        ]);

        $struktur = StrukturKomando::create([
            'ancaman_id'  => $request->ancaman_id,
            'nama_bidang' => $request->nama_bidang,
        ]);

        if ($request->tugas) {
            foreach ($request->tugas as $t) {
                if (!empty($t['judul'])) {
                    TugasFungsi::create([
                        'struktur_komando_id' => $struktur->id,
                        'judul'               => $t['judul'],
                        'deskripsi'           => $t['deskripsi'] ?? null,
                    ]);
                }
            }
        }

        return redirect()
            ->route('struktur-komando.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show($ancaman_id)
    {
        $ancaman = Ancaman::with('bencana')->findOrFail($ancaman_id);

        $strukturKomandos = StrukturKomando::with('tugasFungsi')
            ->where('ancaman_id', $ancaman_id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('struktur_komando.show', compact('ancaman', 'strukturKomandos'));
    }

    public function edit(StrukturKomando $strukturKomando)
    {
        $ancamans = Ancaman::all();
        $strukturKomando->load('tugasFungsi');
        return view('struktur_komando.edit', compact('strukturKomando', 'ancamans'));
    }

    public function update(Request $request, StrukturKomando $strukturKomando)
    {
        $request->validate([
            'ancaman_id'        => 'required',
            'nama_bidang'       => 'required|string|max:255',
            'tugas.*.judul'     => 'nullable|string|max:255',
            'tugas.*.deskripsi' => 'nullable|string',
        ]);

        $strukturKomando->update([
            'ancaman_id'  => $request->ancaman_id,
            'nama_bidang' => $request->nama_bidang,
        ]);

        // Hapus tugas lama lalu insert ulang
        TugasFungsi::where('struktur_komando_id', $strukturKomando->id)->delete();

        if ($request->tugas) {
            foreach ($request->tugas as $t) {
                if (!empty($t['judul'])) {
                    TugasFungsi::create([
                        'struktur_komando_id' => $strukturKomando->id,
                        'judul'               => $t['judul'],
                        'deskripsi'           => $t['deskripsi'] ?? null,
                    ]);
                }
            }
        }

        return redirect()
            ->route('struktur-komando.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(StrukturKomando $strukturKomando)
    {
        // tugas terhapus otomatis karena cascade
        $strukturKomando->delete();

        return redirect()
            ->route('struktur-komando.index')
            ->with('success', 'Data berhasil dihapus');
    }
}