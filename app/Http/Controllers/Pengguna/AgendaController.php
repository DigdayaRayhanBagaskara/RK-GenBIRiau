<?php

namespace App\Http\Controllers\Pengguna;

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
        
            $data = Agenda::where(function($q) {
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
            })
            ->orderBy('id', 'DESC')
            ->get();


        return view('pengguna.agenda.index', compact('data'));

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

    public function show(Agenda $agenda)
    {
        $user = Auth::user();

        if ($agenda->id_divisi != 1) {
            if ($agenda->id_divisi != $user->id_divisi) {
                return redirect()->back()->with('gagal', 'Anda tidak memiliki akses ke agenda ini.');
            }
        }
        if ($agenda->id_komisariat != 1) {
            if ($agenda->id_komisariat != $user->id_komisariat) {
                return redirect()->back()->with('gagal', 'Anda tidak memiliki akses ke agenda ini.');
            }
        }


        $kontribusi = Kontribusi::orderBy('id', 'DESC')->get();
        $logbook = Logbook::where('id_agenda',$agenda->id)->orderBy('id', 'DESC')->get(); 
        $cek = Logbook::where('id_pengguna', Auth::user()->id)->where('id_agenda', $agenda->id)->first();
        // return $cek;
        return view('pengguna.agenda.show', compact('agenda','logbook', 'kontribusi', 'cek'));
    }

    public function absen_datang(Request $request, Agenda $agenda)
    {
        // return $request;
        $userLat = $request->latitude;
        $userLng = $request->longitude;
        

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

        return redirect('/pengguna/agenda/'.$agenda->id)->with(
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

        return redirect('/pengguna/agenda/'.$agenda->id)->with(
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
}
