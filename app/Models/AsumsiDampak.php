<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsumsiDampak extends Model
{
    protected $fillable = [
        'ancaman_id',
        'kategori',
        'deskripsi',
        'file'
    ];

    public function ancaman()
    {
        return $this->belongsTo(Ancaman::class);
    }
}
