<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agenda';
    protected $fillable = [
        'id_pengguna',
        'id_komisariat',
        'id_divisi',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'judul_agenda',
        'lokasi',
        'radius',
    ];
    public function pengguna(){
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id');
    }
    public function komisariat(){
        return $this->belongsTo(Komisariat::class, 'id_komisariat', 'id');
    }
    public function divisi(){
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id');
    }
    
}
