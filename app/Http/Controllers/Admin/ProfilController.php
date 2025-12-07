<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Komisariat;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jabatan = Jabatan::orderBy('id', 'DESC')->get();
        $divisi = Divisi::orderBy('id', 'ASC')->get();
        $komisariat = Komisariat::orderBy('id', 'ASC')->get();
        return view('admin.profil', compact('jabatan', 'divisi', 'komisariat'));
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
    public function show(Pengguna $pengguna)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

        $done = Pengguna::findOrFail($id)->update($data);

        return redirect('/admin/profil')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengguna $pengguna)
    {
        //
    }
}
