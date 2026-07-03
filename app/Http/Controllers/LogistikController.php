<?php

namespace App\Http\Controllers;

use App\Models\Logistik;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class LogistikController extends Controller
{
    public function index()
    {
        $logistiks = Logistik::with('ancaman')->get();

        return view('logistik.index', compact('logistiks'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();

        return view('logistik.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ancaman_id' => 'required',
            'nama_logistik' => 'required',
            'jumlah' => 'required'
        ]);

        Logistik::create($request->all());

        return redirect()
            ->route('logistik.index')
            ->with('success', 'Data logistik berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $logistik = Logistik::findOrFail($id);
        $ancamans = Ancaman::all();

        return view('logistik.edit', compact('logistik', 'ancamans'));
    }

    public function update(Request $request, string $id)
    {
        $logistik = Logistik::findOrFail($id);

        $logistik->update($request->all());

        return redirect()
            ->route('logistik.index')
            ->with('success', 'Data logistik berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $logistik = Logistik::findOrFail($id);

        $logistik->delete();

        return redirect()
            ->route('logistik.index')
            ->with('success', 'Data logistik berhasil dihapus');
    }

    public function show($ancaman_id)
{
    $ancaman = Ancaman::findOrFail($ancaman_id);

    $logistiks = Logistik::where('ancaman_id', $ancaman_id)->get();

    return view('logistik.show', compact('ancaman', 'logistiks'));
}
}
