<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komisariat extends Model
{
    protected $table = 'komisariat';
    protected $fillable = [
        'nama_komisariat',
        'lokasi',
    ];
}
