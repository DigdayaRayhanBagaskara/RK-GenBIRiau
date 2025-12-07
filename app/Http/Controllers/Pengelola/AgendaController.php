<?php

namespace App\Http\Controllers\Pengelola;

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

    public function index()
    {
        $data = Agenda::where('id_pengguna', Auth::user()->id)->orderBy('id', 'DESC')->get();

        return view('pengelola.agenda.index', compact('data'));

    }

    public function searchPlace(Request $request)
    {
        $key = env('GOOGLE_PLACE_API_KEY');
        $query = $request->get('q');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-Goog-Api-Key' => $key,
            'X-Goog-FieldMask' => 'places.id,places.displayName,places.formattedAddress,places.location'
        ])->post('https://places.googleapis.com/v1/places:searchText', [
            'textQuery' => $query
        ]);

        return response()->json(json_decode($response->body()));
    }

    public function create()
    {
        $komisariat = Komisariat::orderBy('id', 'ASC')->get();
        $divisi = Divisi::orderBy('id', 'ASC')->get();
        return view('pengelola.agenda.create', compact('komisariat', 'divisi'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'       => 'required|date',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i',
            'judul_agenda'  => 'required|string|max:255',
            'id_komisariat'      => 'required|exists:komisariat,id',
            'id_divisi'      => 'required|exists:divisi,id',
            'radius'        => 'required|numeric|min:1',
        ]);

        $jamMulai = Carbon::createFromFormat('H:i', $data['jam_mulai']);
        $jamSelesai = Carbon::createFromFormat('H:i', $data['jam_selesai']);

        if ($jamSelesai->lessThanOrEqualTo($jamMulai)) {
            return redirect()->back()->with('gagal', 'Jam selesai harus lebih dari jam mulai!');
        }
        
        $data['lokasi'] = json_encode([
            'id_lokasi' => $request->input('id_lokasi'),
            'nama_lokasi' => $request->input('nama_lokasi'),
            'alamat' => $request->input('alamat'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude')
        ]);

        $data['id_pengguna'] = Auth::user()->id;
        // return $data['lokasi'];
        $done = Agenda::create($data);

        return redirect('/pengelola/agenda')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil ditambah!' : 'Data gagal ditambah!'
        );
    }

    public function show(Agenda $agenda)
    {
        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        $logbook = Logbook::where('id_agenda',$agenda->id)->orderBy('id', 'DESC')->get(); 
        $cek = Logbook::where('id_pengguna', Auth::user()->id)->where('id_agenda', $agenda->id)->first();
        return view('pengelola.agenda.show', compact('agenda','logbook', 'kontribusi', 'cek'));
    }

    
    public function edit(Agenda $agenda)
    {
        $komisariat = Komisariat::orderBy('id', 'DESC')->get();
        $divisi = Divisi::orderBy('id', 'DESC')->get();
        return view('pengelola.agenda.edit', compact('agenda','komisariat','divisi'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $data = $request->validate([
            'tanggal'       => 'required|date',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i|after:jam_mulai',
            'judul_agenda'  => 'required|string|max:255',
            'id_komisariat' => 'required|exists:komisariat,id',
            'id_divisi'     => 'required|exists:divisi,id',
            'radius'        => 'required|numeric|min:1',
        ]);

        $jamMulai = Carbon::createFromFormat('H:i', $data['jam_mulai']);
        $jamSelesai = Carbon::createFromFormat('H:i', $data['jam_selesai']);

        if ($jamSelesai->lessThanOrEqualTo($jamMulai)) {
            return redirect()->back()->with('gagal', 'Jam selesai harus lebih dari jam mulai!');
        }
        $data['lokasi'] = json_encode([
            'id_lokasi'     => $request->id_lokasi,
            'nama_lokasi'   => $request->nama_lokasi,
            'alamat'        => $request->alamat,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
        ]);

        $done = Agenda::findOrFail($agenda->id)->update($data);

        return redirect('/pengelola/agenda')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agenda $agenda)
    {
        $done = Agenda::findOrFail($agenda->id)->delete();
        
        return redirect('/pengelola/agenda')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
}
