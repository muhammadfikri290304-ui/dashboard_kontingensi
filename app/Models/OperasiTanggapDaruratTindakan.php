<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperasiTanggapDaruratTindakan extends Model
{
    use HasFactory;

    protected $table = 'operasi_tanggap_darurat_tindakans';

    protected $fillable = [
        'fase_id',
        'tindakan'
    ];

    public function fase()
    {
        return $this->belongsTo(OperasiTanggapDaruratFase::class, 'fase_id');
    }
}