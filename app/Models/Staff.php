<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;
    protected $table = 'staffs';

    protected $fillable = [
        'user_id',
        'phone',
        'nip',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
