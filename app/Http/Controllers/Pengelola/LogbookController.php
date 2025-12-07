<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Kontribusi;
use App\Models\Logbook;
use App\Models\Pengguna;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function show($id)
    {
        $pengguna = Pengguna::where('id', $id)->first();
        $data = Logbook::where('id_pengguna', $pengguna->id)->orderBy('id', 'DESC')->get();
        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        return view('pengelola.logbook.index', compact('pengguna','data', 'kontribusi'));
    }
    public function update(Request $request, Logbook $logbook)
    {
        $data = $request->validate([
            'id_kontribusi' => 'required|exists:kontribusi,id',
            'keterangan' => 'required|string',
        ]);

        $done = Logbook::findOrFail($logbook->id)->update($data);

        return redirect('/pengelola/logbook/'.$logbook->id)->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }
    public function destroy(Logbook $logbook)
    {
        $done = Logbook::findOrFail($logbook->id)->delete();

        return redirect('/pengelola/logbook')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }

}
