<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Divisi::orderBy('id','DESC')->get();
        return view('admin.divisi.index', compact('data'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.divisi.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_divisi' => 'required|string|max:50|unique:divisi,nama_divisi',
            'deskripsi' => 'required|string',
        ]);

        $done = Divisi::create($data);

        return redirect('/admin/divisi')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil ditambah!' : 'Data gagal ditambah!'
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Divisi $divisi)
    {
        //
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Divisi $divisi)
    {
        return view('admin.divisi.edit', compact('divisi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Divisi $divisi)
    {
        $data = $request->validate([
            'deskripsi' => 'required|string',
        ]);

        $done = Divisi::findOrFail($divisi->id)->update($data);

        return redirect('/admin/divisi')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Divisi $divisi)
    {
        $done = Divisi::findOrFail($divisi->id)->delete();
        
        return redirect('/admin/divisi')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
}
