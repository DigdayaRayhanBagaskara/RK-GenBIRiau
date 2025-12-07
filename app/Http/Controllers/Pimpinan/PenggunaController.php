<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Jabatan;
use App\Models\Divisi;
use App\Models\Komisariat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $data = Pengguna::where('id','!=',1)->where('peran', 'Pengguna')->with(['jabatan', 'divisi', 'komisariat'])->orderBy('id','DESC')->get();
        $jabatan = Jabatan::orderBy('id','DESC')->get();
        $divisi = Divisi::orderBy('id','ASC')->get();
        $komisariat = Komisariat::orderBy('id','ASC')->get();
        
        return view('pimpinan.pengguna.index', compact('data', 'jabatan', 'divisi', 'komisariat'));
    }
}
