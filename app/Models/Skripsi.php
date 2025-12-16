<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skripsi extends Model
{
    protected $table='skripsis';
    protected $fillable = [
        'mahasiswa_id',
        'judul',
        'abstrak',
        'file_skripsi',
        'tahun',
        'status',
        'catatan'
    ];

    // public function mahasiswa()
    // {
    //     return $this->belongsTo(User::class, 'mahasiswa_id');
    // }
    public function mahasiswa()
{
    return $this->belongsTo(Mahasiswa::class);
}

}
