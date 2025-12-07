<?php

namespace App\Http\Controllers\Pengguna;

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
    public function index()
    {
        $pengguna = Pengguna::where('id', Auth::user()->id)->first();
        $data = Logbook::where('id_pengguna', Auth::user()->id)->orderBy('id', 'DESC')->get();
        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        return view('pengguna.logbook.index', compact('pengguna','data', 'kontribusi'));
    }

    public function update(Request $request, Logbook $logbook)
    {
        $data = $request->validate([
            'id_kontribusi' => 'required|exists:kontribusi,id',
            'keterangan' => 'required|string',
        ]);

        $done = Logbook::findOrFail($logbook->id)->update($data);

        return redirect('/pengguna/logbook/'.$logbook->id)->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

    public function destroy(Logbook $logbook)
    {
        $done = Logbook::findOrFail($logbook->id)->delete();

        return redirect('/pengguna/logbook')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
}
