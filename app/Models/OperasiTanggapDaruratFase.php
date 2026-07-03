<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OperasiTanggapDaruratTindakan;

class OperasiTanggapDaruratFase extends Model
{
    use HasFactory;

    protected $table = 'operasi_tanggap_darurat_fases';

    protected $fillable = [
        'ancaman_id',
        'nama_fase',
        'file' // ✅ TAMBAHAN
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }

    public function tindakans()
    {
        return $this->hasMany(OperasiTanggapDaruratTindakan::class, 'fase_id');
    }
}