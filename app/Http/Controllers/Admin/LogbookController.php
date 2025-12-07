<?php

namespace App\Http\Controllers\Admin;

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
    /**
     * Display a listing of the resource.
     */
    public function index(Pengguna $pengguna)
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pengguna = Pengguna::where('id', $id)->first();
        $data = Logbook::where('id_pengguna', $pengguna->id)->orderBy('id', 'DESC')->get();
        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        return view('admin.logbook.index', compact('pengguna','data', 'kontribusi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Logbook $logbook)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Logbook $logbook)
    {
        $data = $request->validate([
            'id_kontribusi' => 'required|exists:kontribusi,id',
            'keterangan' => 'required|string',
        ]);

        $done = Logbook::findOrFail($logbook->id)->update($data);

        return redirect('/admin/logbook/'.$logbook->id)->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Logbook $logbook)
    {
        $done = Logbook::findOrFail($logbook->id)->delete();

        return redirect('/admin/logbook')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }

    public function cetak($id){
        $data = Logbook::where('id_pengguna', $id)->orderBy('id', 'DESC')->get();
        $pengguna = Pengguna::where('id', $id)->first();
        $date = date('D, d-M-Y H:i:s');
        return Pdf::loadView('admin.logbook.cetak', compact('data', 'date', 'pengguna'))->setPaper('A4', 'potrait')->stream('Laporan Detail Logbook '.$pengguna->nama .' - '. $date .'.pdf');
    }
}
