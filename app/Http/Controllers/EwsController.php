<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ews;
use App\Models\Ancaman;

class EwsController extends Controller
{
    public function index()
    {
        $ews = Ews::with('ancaman')->latest()->get();
        return view('ews.index', compact('ews'));
    }

    public function create()
    {
        $ancamans = Ancaman::all();
        return view('ews.create', compact('ancamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Ews::create($request->all());

        return redirect()->route('ews.index')
            ->with('success', 'Data EWS berhasil ditambahkan');
    }

    public function edit($id)
    {
        $ews = Ews::findOrFail($id);
        $ancamans = Ancaman::all();

        return view('ews.edit', compact('ews', 'ancamans'));
    }

    public function update(Request $request, $id)
    {
        $ews = Ews::findOrFail($id);

        $ews->update($request->all());

        return redirect()->route('ews.index')
            ->with('success', 'Data EWS berhasil diupdate');
    }

    public function destroy($id)
    {
        $ews = Ews::findOrFail($id);
        $ews->delete();

        return redirect()->route('ews.index')
            ->with('success', 'Data EWS berhasil dihapus');
    }
}