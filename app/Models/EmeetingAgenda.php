<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmeetingAgenda extends Model
{
    protected $connection = 'mysql_emeeting';
    
    use HasFactory;

    protected $table = 'v_meeting_agenda';
}
