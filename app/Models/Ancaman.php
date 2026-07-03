<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ancaman extends Model
{
    use HasFactory;

    protected $table = 'ancamans';

    protected $fillable = [
        'bencana_id',
        'nama_ancaman',
        'foto',
        'magnitudo',
        'tinggi_gelombang',

        // GUNUNG API
        'radius_erupsi',
        'tinggi_kolom_abu',
        'arah_abu',
        'status_gunung',
        'aktivitas_vulkanik',

        'penduduk_terdampak',
        'korban_jiwa',
        'pengungsi',
        'status'
    ];

    public function bencana()
    {
        return $this->belongsTo(Bencana::class);
    }

    public function skenarioKejadians()
    {
        return $this->hasMany(SkenarioKejadian::class);
    }

    public function wilayahTerdampaks()
    {
        return $this->hasMany(WilayahTerdampak::class);
    }

    public function albumPetas()
    {
        return $this->hasMany(AlbumPeta::class);
    }

    public function petaRawans()
    {
        return $this->hasMany(PetaRawan::class);
    }

    public function jaringanKomunikasis()
    {
        return $this->hasMany(JaringanKomunikasi::class);
    }

    public function strukturKomandos()
    {
        return $this->hasMany(StrukturKomando::class);
    }

    public function operasiTanggapDarurats()
    {
        return $this->hasMany(OperasiTanggapDarurat::class);
    }

    public function logistiks()
    {
        return $this->hasMany(Logistik::class);
    }

    public function asumsiDampaks()
    {
        return $this->hasMany(AsumsiDampak::class);
    }

    public function poskoKomandos()
    {
        return $this->hasMany(PoskoKomando::class);
    }

    public function titikEvakuasis()
    {
        return $this->hasMany(TitikEvakuasi::class);
    }

    public function fasilitasTerdampaks()
    {
        return $this->hasMany(FasilitasTerdampak::class);
    }

    public function dokumens()
    {
        return $this->hasMany(Dokumen::class);
    }
}
