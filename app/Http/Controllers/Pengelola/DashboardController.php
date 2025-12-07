<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $hari_ini = Agenda::where('tanggal', Carbon::now()->format('Y-m-d'))->count();

        $bulan_ini = Agenda::whereBetween('tanggal', [
            Carbon::now()->startOfMonth()->format('Y-m-d'),
            Carbon::now()->endOfMonth()->format('Y-m-d')
        ])->count();

        $seluruhnya = Agenda::count();

        $total_anggota = Pengguna::where('peran','Pengguna')->count();

        return view('pengelola.index', compact('hari_ini', 'bulan_ini', 'seluruhnya', 'total_anggota'));

    }
}
