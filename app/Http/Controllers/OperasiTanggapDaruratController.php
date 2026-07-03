<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OperasiTanggapDaruratFase;
use App\Models\OperasiTanggapDaruratTindakan;
use App\Models\Ancaman;
use Illuminate\Support\Facades\Storage;

class OperasiTanggapDaruratController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $fases = OperasiTanggapDaruratFase::with('ancaman')
                    ->latest()
                    ->get();

        return view('operasi_tanggap_darurat.index', compact('fases'));
    }

    // ================= CREATE =================
    public function create()
    {
        $ancamans = Ancaman::all();

        return view('operasi_tanggap_darurat.create', compact('ancamans'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_fase' => 'required|string|max:255',
            'tindakan.*' => 'required|string',
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240'
        ]);

        // upload file (1 file per fase)
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('operasi', 'public');
        }

        // simpan fase
        $fase = OperasiTanggapDaruratFase::create([
            'ancaman_id' => $request->ancaman_id,
            'nama_fase' => $request->nama_fase,
            'file' => $filePath
        ]);

        // simpan banyak tindakan
        if ($request->tindakan) {
            foreach ($request->tindakan as $tindakanText) {
                OperasiTanggapDaruratTindakan::create([
                    'fase_id' => $fase->id,
                    'tindakan' => $tindakanText
                ]);
            }
        }

        return redirect()->route('operasi.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // ================= SHOW =================
    public function show($id)
    {
        // ✅ sekarang tampilkan 1 fase saja (sesuai klik)
        $fase = OperasiTanggapDaruratFase::with(['ancaman', 'tindakans'])
                    ->findOrFail($id);

        return view('operasi_tanggap_darurat.show', compact('fase'));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $fase = OperasiTanggapDaruratFase::with('tindakans')->findOrFail($id);
        $ancamans = Ancaman::all();

        return view('operasi_tanggap_darurat.edit', compact('fase', 'ancamans'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_fase' => 'required|string|max:255',
            'tindakan.*' => 'required|string',
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240'
        ]);

        $fase = OperasiTanggapDaruratFase::findOrFail($id);

        // upload file baru (jika ada)
        if ($request->hasFile('file')) {

            // hapus file lama
            if ($fase->file) {
                Storage::disk('public')->delete($fase->file);
            }

            $filePath = $request->file('file')->store('operasi', 'public');
            $fase->file = $filePath;
        }

        $fase->update([
            'nama_fase' => $request->nama_fase
        ]);

        // hapus tindakan lama
        OperasiTanggapDaruratTindakan::where('fase_id', $fase->id)->delete();

        // simpan ulang tindakan
        foreach ($request->tindakan as $tindakanText) {
            OperasiTanggapDaruratTindakan::create([
                'fase_id' => $fase->id,
                'tindakan' => $tindakanText
            ]);
        }

        return redirect()->route('operasi.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $fase = OperasiTanggapDaruratFase::findOrFail($id);

        // hapus file
        if ($fase->file) {
            Storage::disk('public')->delete($fase->file);
        }

        $fase->delete();

        return redirect()->route('operasi.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function showSingle($id)
{
    $operasi = OperasiTanggapDaruratFase::with(['ancaman.bencana', 'tindakans'])->findOrFail($id);
    $ancaman    = $operasi->ancaman;
    $ancaman_id = $ancaman->id;

    // ✅ TAMBAHKAN INI
    $prevFase = OperasiTanggapDaruratFase::where('ancaman_id', $ancaman_id)
        ->where('id', '<', $operasi->id)
        ->orderBy('id', 'desc')
        ->first();

    $nextFase = OperasiTanggapDaruratFase::where('ancaman_id', $ancaman_id)
        ->where('id', '>', $operasi->id)
        ->orderBy('id', 'asc')
        ->first();

    return view('operasi_tanggap_darurat.show_single', compact(
        'operasi',
        'ancaman',
        'ancaman_id',
        'prevFase',   // ✅ WAJIB
        'nextFase'    // ✅ WAJIB
    ));
}
}