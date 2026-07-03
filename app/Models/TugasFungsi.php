<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TugasFungsi extends Model
{
    use HasFactory;

    protected $fillable = [
        'struktur_komando_id',
        'judul',
        'deskripsi'
    ];

    // Relasi ke Struktur Komando
    public function strukturKomando()
    {
        return $this->belongsTo(StrukturKomando::class);
    }
}