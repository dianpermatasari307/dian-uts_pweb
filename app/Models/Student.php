<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama_lengkap',
        'email',
        'no_hp',
        'jurusan',
        'semester',
        'ipk',
        'status',
    ];

    protected $casts = [
        'ipk' => 'float',
    ];
}
