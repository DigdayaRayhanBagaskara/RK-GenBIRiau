<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $table = 'logbook';
    protected $fillable = [
        'id_pengguna',
        'id_agenda',
        'id_kontribusi',
        'jam_datang',
        'jam_pulang',
        'keterangan',
    ];
    public function pengguna(){
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id');
    }
    public function kontribusi(){
        return $this->belongsTo(Kontribusi::class, 'id_kontribusi', 'id');
    }
    public function agenda(){
        return $this->belongsTo(Agenda::class, 'id_agenda', 'id');
    }
}
