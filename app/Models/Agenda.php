<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;
    
    // protected $connection = 'mysql_local';    

    protected $table = 't_agenda';

    protected $fillable = [
        'agenda',
        'judul',
        'deskripsi',
        'tempat',
        'pelaksana', 
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'tipe',
        'tipe_tempat',
        'slug',
        'status',
        'id_user',
        'tgl_konfirmasi_mulai',
        'tgl_konfirmasi_selesai',
        'is_emeeting',
        'id_emeeting',
        'nik'
    ];
}
