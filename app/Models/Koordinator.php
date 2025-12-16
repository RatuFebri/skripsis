<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Koordinator extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prodi_id',
        'phone',
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // relasi ke prodi
    public function prodi()
    {
        return $this->belongsTo(\App\Models\Prodi::class);
    }
}
