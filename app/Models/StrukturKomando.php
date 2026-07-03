<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StrukturKomando extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancaman_id',
        'nama_bidang'
    ];

    // Relasi ke Ancaman
    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }

    // Relasi ke Tugas & Fungsi (1 ke banyak)
    public function tugasFungsi()
    {
        return $this->hasMany(TugasFungsi::class);
    }
}