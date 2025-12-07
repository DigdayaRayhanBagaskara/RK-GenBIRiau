<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Divisi;
use App\Models\Komisariat;
use App\Models\Kontribusi;
use App\Models\Logbook;
use App\Models\Pengguna;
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

        // elseif ($user->peran == 'Anggota') {
        //     $data = Agenda::where('id_komisariat', 1)->and('id_divisi', 1)
        //             ->orWhere('id_komisariat', Auth::user()->id_komisariat)->and('id_divisi', 1)
        //             ->orWhere('id_komisariat', Auth::user()->id_komisariat)->and('id_divisi', Auth::user()->id_divisi)
        //             ->orderBy('id', 'DESC')->get();
        // }

        return view('admin.agenda.index', compact('data'));

    }
    
    /**
     * Show the form for creating a new resource.
     */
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
        return view('admin.agenda.create', compact('komisariat', 'divisi'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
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

        return redirect('/admin/agenda')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil ditambah!' : 'Data gagal ditambah!'
        );
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Agenda $agenda)
    {
        $user = Auth::user();

        //untuk anggota
        // if ($agenda->id_divisi != 1) {
        //     if ($agenda->id_divisi != $user->id_divisi) {
        //         return redirect()->back()->with('gagal', 'Anda tidak memiliki akses ke agenda ini.');
        //     }
        // }
        // if ($agenda->id_komisariat != 1) {
        //     if ($agenda->id_komisariat != $user->id_komisariat) {
        //         return redirect()->back()->with('gagal', 'Anda tidak memiliki akses ke agenda ini.');
        //     }
        // }


        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        $logbook = Logbook::where('id_agenda',$agenda->id)->orderBy('id', 'DESC')->get(); 
        $cek = Logbook::where('id_pengguna', Auth::user()->id)->where('id_agenda', $agenda->id)->first();
        // return $cek;
        return view('admin.agenda.show', compact('agenda','logbook', 'kontribusi', 'cek'));
    }

    public function absen_datang(Request $request, Agenda $agenda)
    {
        // return $request;
        $userLat = $request->latitude;
        $userLng = $request->longitude;

        return $request;

        // Cek apakah data lokasi tersedia
        if (!$userLat || !$userLng) {
            return redirect()->back()->with('gagal', 'Gagal absen, lokasi tidak tersedia.');
        }

        $lokasiAgenda = json_decode($agenda->lokasi, true);
        $agendaLat = $lokasiAgenda['latitude'];
        $agendaLng = $lokasiAgenda['longitude'];

        $distance = $this->calculateDistance($userLat, $userLng, $agendaLat, $agendaLng); // dalam meter

        if ($distance > $agenda->radius) {
            return redirect()->back()->with('gagal', 'Gagal absen, kamu berada di luar area yang diizinkan.');
        }

        // Simpan absen jika lokasi valid
        $data = [
            'id_pengguna' => Auth::user()->id,
            'id_agenda' => $agenda->id,
            'jam_datang' => Carbon::now(),
        ];

        $done = Logbook::create($data);

        return redirect('/admin/agenda/'.$agenda->id)->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Kamu berhasil Absen Datang!' : 'Kamu gagal Absen Datang!'
        );
    }

    public function absen_pulang(Request $request, Agenda $agenda)
    {
        $request->validate([
            'id_kontribusi' => 'required|exists:kontribusi,id',
            'keterangan' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Ambil lokasi user
        $userLat = $request->latitude;
        $userLng = $request->longitude;

        // Ambil lokasi agenda dari JSON
        $lokasiAgenda = json_decode($agenda->lokasi, true);
        $agendaLat = $lokasiAgenda['latitude'] ?? null;
        $agendaLng = $lokasiAgenda['longitude'] ?? null;

        if (!$agendaLat || !$agendaLng) {
            return redirect()->back()->with('gagal', 'Lokasi agenda tidak valid.');
        }

        $distance = $this->calculateDistance($userLat, $userLng, $agendaLat, $agendaLng);

        if ($distance > $agenda->radius) {
            return redirect()->back()->with('gagal', 'Gagal absen, kamu berada di luar radius agenda.');
        }

        // Cek apakah masih tanggal yang sama
        $now = Carbon::now();
        if ($now->format('Y-m-d') != Carbon::parse($agenda->tanggal)->format('Y-m-d')) {
            return redirect()->back()->with('gagal', 'Gagal absen, sudah melewati hari agenda.');
        }

        // Update logbook
        $done = Logbook::where('id_pengguna', Auth::user()->id)
            ->where('id_agenda', $agenda->id)
            ->update([
                'jam_pulang' => $now,
                'id_kontribusi' => $request->id_kontribusi,
                'keterangan' => $request->keterangan,
            ]);

        return redirect('/admin/agenda/'.$agenda->id)->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Kamu berhasil Absen Pulang!' : 'Kamu gagal Absen Pulang!'
        );
    }

    // Fungsi hitung jarak menggunakan Haversine Formula
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Agenda $agenda)
    {
        $komisariat = Komisariat::orderBy('id', 'DESC')->get();
        $divisi = Divisi::orderBy('id', 'DESC')->get();
        return view('admin.agenda.edit', compact('agenda','komisariat','divisi'));
    }

    /**
     * Update the specified resource in storage.
     */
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

        return redirect('/admin/agenda')->with(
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
        
        return redirect('/admin/agenda')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
    public function cetak($id){
        $logbook = Logbook::where('id_agenda', $id)->orderBy('id', 'DESC')->get();
        $agenda = Agenda::where('id', $id)->first();
        $date = date('D, d-M-Y H:i:s');
        return Pdf::loadView('admin.agenda.cetak', compact('logbook', 'date', 'agenda'))->setPaper('A4', 'potrait')->stream('Laporan Detail Logbook '.$agenda->judul_agenda .' - '. $date .'.pdf');
    }
}
