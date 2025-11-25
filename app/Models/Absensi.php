<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;
    
    // protected $connection = 'mysql_local';
    protected $table = 't_absensi_apel';
    protected $fillable = [
        'id_agenda',
        'peserta',
        'nip',
        'tgl',
        'nama',
        'instansi_asal',
        'jabatan',
        'tingkat_jabatan',
        'unit_kerja',
        'email',
        'hp',
        'jenis_kelamin',
        'bank',
        'rekening',
        'nama_pemilik_rekening',
        'ttd',
        'ttd_base64',
        'tempat_lahir',
        'tanggal_lahir',
        'nik',
        'mulai_bekerja',
        'path_pdf',
        'simpanan_pokok',
        'simpanan_wajib',
        'simpanan_sukarela',
        'jenis_simpanan_sukarela',
    ];
}
