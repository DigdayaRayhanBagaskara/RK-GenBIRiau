<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontribusi;
use Illuminate\Http\Request;

class KontribusiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = KOntribusi::orderBy('id','DESC')->get();
        return view('admin.kontribusi.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kontribusi.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kontribusi' => 'required|string|max:50|unique:kontribusi,nama_kontribusi',
            'nama_kontribusi' => 'required|string|max:100',
            'point_kontribusi' => 'required|numeric|min:0',
        ]);

        $done = Kontribusi::create($data);

        return redirect('/admin/kontribusi')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil ditambah!' : 'Data gagal ditambah!'
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Kontribusi $kontribusi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kontribusi $kontribusi)
    {
        return view('admin.kontribusi.edit', compact('kontribusi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kontribusi $kontribusi)
    {
        $data = $request->validate([
            'nama_kontribusi' => 'required|string|max:100',
            'point_kontribusi' => 'required|string',
        ]);

        $done = Kontribusi::findOrFail($kontribusi->id)->update($data);

        return redirect('/admin/kontribusi')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kontribusi $kontribusi)
    {
        $done = Kontribusi::findOrFail($kontribusi->id)->delete();

        return redirect('/admin/kontribusi')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
}
