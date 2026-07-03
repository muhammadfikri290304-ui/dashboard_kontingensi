<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ews extends Model
{
    protected $table = 'ews';

    protected $fillable = [
        'ancaman_id',
        'nama',
        'alamat',
        'kab_kota',
        'kepemilikan',
        'tahun',
        'lintang',
        'bujur',
        'keterangan',
        'kondisi',
        'no_1'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}