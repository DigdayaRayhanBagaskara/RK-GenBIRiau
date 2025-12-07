<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontribusi extends Model
{
    protected $table = 'kontribusi';
    protected $fillable = [
        'nama_kontribusi',
        'point_kontribusi',
    ];
}
