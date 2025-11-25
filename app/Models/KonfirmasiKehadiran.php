<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonfirmasiKehadiran extends Model
{
    use HasFactory;

    protected $table = 't_konfirmasi_kehadiran';
    protected $fillable = [
        'id_agenda',
        'peserta',
        'nip',
        'nama',
        'instansi_asal',
        'jabatan',
        'tingkat_jabatan',
        'unit_kerja',
        'jenis_kelamin',
        'email',
        'handphone',
        'tipe_peserta',
        'status_konfirmasi',
        'tgl_konfirmasi',
    ];
}
