<?php

namespace App\Http\Controllers;

use App\Models\Ancaman;
use App\Models\Bencana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AncamanController extends Controller
{
    public function index()
    {
        $ancamans = Ancaman::with('bencana')->latest()->get();
        return view('ancaman.index', compact('ancamans'));
    }

    public function create()
    {
        $bencanas = Bencana::all();
        return view('ancaman.create', compact('bencanas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bencana_id'   => 'required',
            'nama_ancaman' => 'required',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'bencana_id', 'nama_ancaman', 'magnitudo',
            'tinggi_gelombang', 'radius_erupsi', 'tinggi_kolom_abu',
            'arah_abu', 'status_gunung', 'aktivitas_vulkanik',
            'penduduk_terdampak', 'korban_jiwa', 'pengungsi', 'status'
        ]);

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ancaman', 'public');
        }

        Ancaman::create($data);

        return redirect()->route('ancaman.index')
            ->with('success', 'Data ancaman berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $ancaman = Ancaman::with('bencana')->findOrFail($id);
        return view('ancaman.show', compact('ancaman'));
    }

    public function edit(string $id)
    {
        $ancaman  = Ancaman::findOrFail($id);
        $bencanas = Bencana::all();
        return view('ancaman.edit', compact('ancaman', 'bencanas'));
    }

    public function update(Request $request, string $id)
    {
        $ancaman = Ancaman::findOrFail($id);

        $request->validate([
            'bencana_id'   => 'required',
            'nama_ancaman' => 'required',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'bencana_id', 'nama_ancaman', 'magnitudo',
            'tinggi_gelombang', 'radius_erupsi', 'tinggi_kolom_abu',
            'arah_abu', 'status_gunung', 'aktivitas_vulkanik',
            'penduduk_terdampak', 'korban_jiwa', 'pengungsi', 'status'
        ]);

        // Ganti foto jika ada upload baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage
            if ($ancaman->foto) {
                Storage::disk('public')->delete($ancaman->foto);
            }
            $data['foto'] = $request->file('foto')->store('ancaman', 'public');
        }

        $ancaman->update($data);

        return redirect()->route('ancaman.index')
            ->with('success', 'Data ancaman berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $ancaman = Ancaman::findOrFail($id);

        // Hapus foto dari storage saat data dihapus
        if ($ancaman->foto) {
            Storage::disk('public')->delete($ancaman->foto);
        }

        $ancaman->delete();

        return redirect()->route('ancaman.index')
            ->with('success', 'Data ancaman berhasil dihapus');
    }
}