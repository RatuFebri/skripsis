<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'prodi_id',
        'angkatan',
        'status',
        'user_id'

    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

public function skripsi()
{
    return $this->hasOne(\App\Models\Skripsi::class);
}

    
}

