<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerubahanPerpres extends Model
{
    use HasFactory;
    protected $table = 't_perubahan_perpres';
    protected $fillable = [
        'id',
        'nip',
        'nama',
        'jabatan',
        'instansi',
        'no_telepon_seluler',
        'email',
        'persetujuan',
        'ttd_base64',
        'created_at',
        'updated_at',
        'catatan'
    ];
}
