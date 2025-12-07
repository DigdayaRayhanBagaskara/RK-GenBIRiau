<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Divisi;
use App\Models\Komisariat;
use App\Models\Kontribusi;
use App\Models\Logbook;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Agenda::orderBy('id', 'DESC')->get();
        return view('pimpinan.agenda.index', compact('data'));
    }

    public function show(Agenda $agenda)
    {
        $user = Auth::user();

        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        $logbook = Logbook::where('id_agenda',$agenda->id)->orderBy('id', 'DESC')->get(); 
        $cek = Logbook::where('id_pengguna', Auth::user()->id)->where('id_agenda', $agenda->id)->first();
        return view('pimpinan.agenda.show', compact('agenda','logbook', 'kontribusi', 'cek'));
    }

    public function cetak($id){
        $logbook = Logbook::where('id_agenda', $id)->orderBy('id', 'DESC')->get();
        $agenda = Agenda::where('id', $id)->first();
        $date = date('D, d-M-Y H:i:s');
        return Pdf::loadView('pimpinan.agenda.cetak', compact('logbook', 'date', 'agenda'))->setPaper('A4', 'potrait')->stream('Laporan Detail Logbook '.$agenda->judul_agenda .' - '. $date .'.pdf');
    }
}
