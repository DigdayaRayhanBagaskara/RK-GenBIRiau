<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komisariat;
use Illuminate\Http\Request;

class KomisariatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Komisariat::orderBy('id','DESC')->get();
        return view('admin.komisariat.index', compact('data'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.komisariat.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_komisariat' => 'required|string|max:100|unique:komisariat,nama_komisariat',
            'lokasi' => 'required|string',
        ]);

        $done = Komisariat::create($data);

        return redirect('/admin/komisariat')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil ditambah!' : 'Data gagal ditambah!'
        );
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Komisariat $komisariat)
    {
        //
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Komisariat $komisariat)
    {
        return view('admin.komisariat.edit', compact('komisariat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Komisariat $komisariat)
    {
        $data = $request->validate([
            'lokasi' => 'required|string',
        ]);

        $done = Komisariat::findOrFail($komisariat->id)->update($data);

        return redirect('/admin/komisariat')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil diubah!' : 'Data gagal diubah!'
        );

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Komisariat $komisariat)
    {
        $done = Komisariat::findOrFail($komisariat->id)->delete();
        
        return redirect('/admin/komisariat')->with(
            $done ? 'berhasil' : 'gagal',
            $done ? 'Data berhasil dihapus!' : 'Data gagal dihapus!'
        );
    }
}
