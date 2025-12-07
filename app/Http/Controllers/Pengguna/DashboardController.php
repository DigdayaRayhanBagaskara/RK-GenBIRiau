<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $divisi_komisariat = Agenda::where(function($q) {
                $q->where('id_komisariat', Auth::user()->id_komisariat)
                ->where('id_divisi', Auth::user()->id_divisi);
            })->count();

        $komisariat = Agenda::where(function($q) {
                $q->where('id_komisariat', Auth::user()->id_komisariat)
                ->where('id_divisi', 1);
            })->count();

        $wilayah = Agenda::where(function($q) {
                $q->where('id_komisariat', 1)
                ->where('id_divisi', 1);
            })->count();

        $seluruhnya = Agenda::where(function($q) {
            $q->where('id_komisariat', 1)
            ->where('id_divisi', 1);
        })
        ->orWhere(function($q) {
            $q->where('id_komisariat', Auth::user()->id_komisariat)
            ->where('id_divisi', 1);
        })
        ->orWhere(function($q) {
            $q->where('id_komisariat', Auth::user()->id_komisariat)
            ->where('id_divisi', Auth::user()->id_divisi);
        })->count();

        return view('pengguna.index', compact('divisi_komisariat', 'komisariat', 'wilayah','seluruhnya'));

    }
}
