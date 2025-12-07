<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Jabatan;
use App\Models\Divisi;
use App\Models\Komisariat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Pengguna::where('id','!=',1)->with(['jabatan', 'divisi', 'komisariat'])->orderBy('id','DESC')->get();
        // return $data;   
        $jabatan = Jabatan::orderBy('id','DESC')->get();
        $divisi = Divisi::orderBy('id','ASC')->get();
        $komisariat = Komisariat::orderBy('id','ASC')->get();
        return view('admin.pengguna.index', compact('data', 'jabatan', 'divisi', 'komisariat'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jabatan = Jabatan::orderBy('id', 'DESC')->get();
        $divisi = Divisi::orderBy('id', 'DESC')->get();
        $komisariat = Komisariat::orderBy('id', 'ASC')->get();
        return view('admin.pengguna.create', compact('jabatan', 'divisi', 'komisariat'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:12|unique:pengguna,nim',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',

            'id_jabatan' => 'required|exists:jabatan,id',
            'id_divisi' => 'nullable|exists:divisi,id',
            'id_komisariat' => 'nullable|exists:komisariat,id',

            'password' => 'required|string|min:8|same:konfirmasi_password',
            'konfirmasi_password' => 'required|string|min:8',

            'peran' => 'required|in:Administrator,Pimpinan,Pengelola,Pengguna',
        ]);
        $data['password'] = Hash::make($data['password']);

        $done = Pengguna::create($data);
        
        return redirect('/admin/pengguna')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil ditambah!' : 'Data gagal ditambah!'
        );
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Pengguna $pengguna)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengguna $pengguna)
    {
        $jabatan = Jabatan::orderBy('id', 'DESC')->get();
        $divisi = Divisi::orderBy('id', 'ASC')->get();
        $komisariat = Komisariat::orderBy('id', 'ASC')->get();
        return view('admin.pengguna.edit', compact('pengguna','jabatan', 'divisi', 'komisariat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengguna $pengguna)
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',

            'id_jabatan' => 'required|exists:jabatan,id',
            'id_divisi' => 'nullable|exists:divisi,id',
            'id_komisariat' => 'nullable|exists:komisariat,id',

            'peran' => 'required|in:Administrator,Pimpinan,Pengelola,Pengguna',
        ];

        // Validasi password hanya jika diisi
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|same:konfirmasi_password';
            $rules['konfirmasi_password'] = 'required|string|min:8';
        }

        $data = $request->validate($rules);

        // Hash password jika ada
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
            unset($data['konfirmasi_password']);
        }

        $done = Pengguna::findOrFail($pengguna->id)->update($data);

        return redirect('/admin/pengguna')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengguna $pengguna)
    {
        $done = Pengguna::findOrFail($pengguna->id)->delete();

        return redirect('/admin/pengguna')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
    
}
