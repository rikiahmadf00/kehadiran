<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voting extends Model
{
    use HasFactory;

    protected $table = 't_voting';
    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'unit_kerja',
        'tipe',
        'ketua',
        'sekretaris',
        'bendahara',
        'koordinator',
        'anggota_i',
        'anggota_ii',
    ];
}
