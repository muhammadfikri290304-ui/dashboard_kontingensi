<?php

namespace App\Http\Controllers;

use App\Models\Ancaman;
use App\Models\AsumsiDampak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsumsiDampakController extends Controller
{
    public function index()
    {
        $data = AsumsiDampak::with('ancaman')
            ->latest()
            ->get();

        return view('asumsi_dampak.index', compact('data'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('asumsi_dampak.create', compact('ancamans'));
    }

   public function store(Request $request)
{
    $request->validate([
        'ancaman_id' => 'required',
        'kategori' => 'required',
        'deskripsi' => 'required',
        'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048'
    ]);

    $data = $request->all();

    // upload file
    if ($request->hasFile('file')) {
        $data['file'] = $request->file('file')->store('asumsi_dampak', 'public');
    }

    AsumsiDampak::create($data);

    return redirect()
        ->route('asumsi-dampak.index')
        ->with('success', 'Data asumsi dampak berhasil ditambahkan');
}

public function show($id)
{
    $item = AsumsiDampak::findOrFail($id);
    return view('asumsi_dampak.show', compact('item'));
}

    public function edit(string $id)
    {
        $asumsiDampak = AsumsiDampak::findOrFail($id);

        $ancamans = Ancaman::all();

        return view('asumsi_dampak.edit', compact(
            'asumsiDampak',
            'ancamans'
        ));
    }

   public function update(Request $request, string $id)
{
    $asumsiDampak = AsumsiDampak::findOrFail($id);

    $request->validate([
        'ancaman_id' => 'required',
        'kategori' => 'required',
        'deskripsi' => 'required',
        'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048'
    ]);

    $data = $request->all();

    // jika upload file baru
    if ($request->hasFile('file')) {

        // hapus file lama (jika ada)
        if ($asumsiDampak->file && Storage::disk('public')->exists($asumsiDampak->file)) {
            Storage::disk('public')->delete($asumsiDampak->file);
        }

        $data['file'] = $request->file('file')->store('asumsi_dampak', 'public');
    }

    $asumsiDampak->update($data);

    return redirect()
        ->route('asumsi-dampak.index')
        ->with('success', 'Data asumsi dampak berhasil diupdate');
}

    public function destroy(string $id)
    {
        $asumsiDampak = AsumsiDampak::findOrFail($id);

        $asumsiDampak->delete();

        return redirect()
            ->route('asumsi-dampak.index')
            ->with('success', 'Data asumsi dampak berhasil dihapus');
    }
}