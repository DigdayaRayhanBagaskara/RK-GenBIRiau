<?php

namespace App\Http\Controllers\Pengguna;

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
        return view('pengguna.profil', compact('jabatan', 'divisi', 'komisariat'));
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',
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

        return redirect('/pengguna/profil')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

}
