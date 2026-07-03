<?php

namespace App\Http\Controllers;

use App\Models\TitikEvakuasi;
use App\Models\Ews;
use App\Models\Ancaman;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    public function index($ancaman_id)
{
    $ancaman = Ancaman::with('bencana')->findOrFail($ancaman_id);

    $titikEvakuasi = TitikEvakuasi::where('ancaman_id', $ancaman_id)
        ->with('ancaman.bencana')
        ->get();

    // ✅ LOGIKA FILTER EWS
    if ($ancaman->nama_ancaman == 'Gunung Marapi') {
        $ews = collect(); // kosongkan
    } else {
        $ews = Ews::where('ancaman_id', $ancaman_id)->get();
    }

    return view('peta.index', compact(
        'ancaman',
        'ancaman_id',
        'titikEvakuasi',
        'ews'
    ));
}
}