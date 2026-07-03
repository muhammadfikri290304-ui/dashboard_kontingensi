<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bencana;
use App\Models\Ancaman;
use App\Models\SkenarioKejadian;
use App\Models\WilayahTerdampak;
use App\Models\AsumsiDampak;
use App\Models\FasilitasTerdampak;
use App\Models\Logistik;
use App\Models\StrukturKomando;
use App\Models\PoskoKomando;
use App\Models\TitikEvakuasi;
use App\Models\JaringanKomunikasi;
use App\Models\OperasiTanggapDaruratFase;
use App\Models\PetaRawan;
use App\Models\AlbumPeta;
use App\Models\Dokumen;
use App\Models\Ews;

class GunungMarapiController extends Controller
{
    public function index($ancaman_id = null)
    {
        // ── Query ancaman gunung api ──
        $query = Ancaman::with('bencana')
            ->whereHas('bencana', function ($q) {
                $q->where('jenis_bencana', 'gunung_api');
            });

        // ── Jika ada ID dipilih ──
        if ($ancaman_id) {
            $query->where('id', $ancaman_id);
        }

        // ── Ambil data gunung api pertama / sesuai ID ──
        $ancaman = $query->firstOrFail();

        // ── Simpan ID aktif ──
        $ancaman_id = $ancaman->id;

        // ── Skenario Kejadian ──
        $skenario = SkenarioKejadian::where('ancaman_id', $ancaman_id)->first();

        // ── Wilayah Terdampak ──
        $wilayahTerdampaks = WilayahTerdampak::where('ancaman_id', $ancaman_id)->get();

        // ── Ringkasan total wilayah terdampak ──
        $totalWilayah = [
            'jumlah_penduduk' => $wilayahTerdampaks->sum('jumlah_penduduk'),
            'mengungsi'       => $wilayahTerdampaks->sum('mengungsi'),
            'meninggal'       => $wilayahTerdampaks->sum('meninggal'),
            'hilang'          => $wilayahTerdampaks->sum('hilang'),
            'luka_berat'      => $wilayahTerdampaks->sum('luka_berat'),
            'luka_sedang'     => $wilayahTerdampaks->sum('luka_sedang'),
            'luka_ringan'     => $wilayahTerdampaks->sum('luka_ringan'),
            'wna_terdampak'   => $wilayahTerdampaks->sum('wna_terdampak'),
        ];

        // ── Asumsi Dampak ──
        $asumsiDampaks = AsumsiDampak::where('ancaman_id', $ancaman_id)
            ->get()
            ->groupBy('kategori');

        // ── Fasilitas Terdampak ──
        $fasilitasTerdampaks = FasilitasTerdampak::where('ancaman_id', $ancaman_id)
            ->get()
            ->groupBy('kategori');

        // ── Logistik ──
        $logistiks = Logistik::where('ancaman_id', $ancaman_id)->get();

        // ── Struktur Komando ──
        $strukturKomandos = StrukturKomando::where('ancaman_id', $ancaman_id)->get();

        // ── Posko Komando ──
        $poskoKomandos = PoskoKomando::where('ancaman_id', $ancaman_id)->get();

        // ── Titik Evakuasi ──
        $titikEvakuasis = TitikEvakuasi::where('ancaman_id', $ancaman_id)
            ->where('status', 'aktif')
            ->get();

             $ews = Ews::where('ancaman_id', $ancaman_id)->get();

$ewsAktif = Ews::where('ancaman_id', $ancaman_id)
    ->where('kondisi', 'Aktif')
    ->count();

$ewsTidakAktif = Ews::where('ancaman_id', $ancaman_id)
    ->where('kondisi', 'Tidak Aktif')
    ->count();

        $totalKapasitasEvakuasi = $titikEvakuasis->sum('kapasitas');
        $jumlahShelterAktif     = $titikEvakuasis->count();

        // ── Jaringan Komunikasi ──
        $jaringanKomunikasis = JaringanKomunikasi::where('ancaman_id', $ancaman_id)->get();

        // ── Operasi Tanggap Darurat ──
        $OperasiTanggapDaruratFase = OperasiTanggapDaruratFase::where('ancaman_id', $ancaman_id)->get();

        // ── Peta Rawan ──
        $petaRawans = PetaRawan::where('ancaman_id', $ancaman_id)
            ->get()
            ->groupBy('level_risiko');

        // ── Album Peta ──
        $albumPetas = AlbumPeta::where('ancaman_id', $ancaman_id)->get();

        // ── Dokumen ──
        $dokumens = Dokumen::where('ancaman_id', $ancaman_id)->get();

        // ── Semua ancaman gunung api ──
        $semuaAncaman = Ancaman::with('bencana')
            ->whereHas('bencana', function ($q) {
                $q->where('jenis_bencana', 'gunung_api');
            })
            ->get();

        return view('gunung_marapi', compact(
            'ancaman',
            'skenario',
            'wilayahTerdampaks',
            'totalWilayah',
            'asumsiDampaks',
            'fasilitasTerdampaks',
            'logistiks',
            'strukturKomandos',
            'poskoKomandos',
            'titikEvakuasis',
                'ews',
            'totalKapasitasEvakuasi',
            'jumlahShelterAktif',
            'jaringanKomunikasis',
            'OperasiTanggapDaruratFase',
            'petaRawans',
            'albumPetas',
            'dokumens',
            'semuaAncaman',
            'ancaman_id',
            'ewsAktif',
'ewsTidakAktif',
        ));
    }
}
