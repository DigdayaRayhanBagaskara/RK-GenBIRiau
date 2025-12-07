<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $fillable = [
        'nama',
        'nim',
        'jenis_kelamin',
        'no_telepon',
        'alamat',
        'id_jabatan',
        'id_divisi',
        'id_komisariat',
        'peran',
        'password',
    ];
    public function jabatan(){
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id');
    }
    public function divisi(){
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id');
    }
    public function komisariat(){
        return $this->belongsTo(Komisariat::class, 'id_komisariat', 'id');
    }
}
