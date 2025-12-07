<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Kontribusi;
use App\Models\Logbook;
use App\Models\Pengguna;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public function show($id)
    {
        $pengguna = Pengguna::where('id', $id)->first();
        $data = Logbook::where('id_pengguna', $pengguna->id)->orderBy('id', 'DESC')->get();
        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        return view('pimpinan.logbook.index', compact('pengguna','data', 'kontribusi'));
    }

    public function cetak($id){
        $data = Logbook::where('id_pengguna', $id)->orderBy('id', 'DESC')->get();
        $pengguna = Pengguna::where('id', $id)->first();
        $date = date('D, d-M-Y H:i:s');
        return Pdf::loadView('pimpinan.logbook.cetak', compact('data', 'date', 'pengguna'))->setPaper('A4', 'potrait')->stream('Laporan Detail Logbook '.$pengguna->nama .' - '. $date .'.pdf');
    }
}
