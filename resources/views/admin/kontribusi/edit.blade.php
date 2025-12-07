@extends('admin.template')

@section('title')
<h3 class="font-weight-bold">Pengaturan - Kontribusi</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
        @if(session('gagal'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('gagal') }}
            <button type="button" class="btn btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <form method="POST" action="/admin/kontribusi/{{$kontribusi->id}}">
            @csrf
            @method('put')
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Ubah Data</div>
            <div class="card-body">

                <input type="text" name="nama_kontribusi" readonly value="{{$kontribusi->nama_kontribusi}}" class="form-control mb-2" required placeholder="Nama Kontribusi">
                
                <input type="text" name="deskripsi" value="{{$kontribusi->deskripsi}}" class="form-control mb-2" required placeholder="Deskripsi">
                
                <input type="text" name="point_kontribusi" value="{{$kontribusi->point_kontribusi}}" class="form-control mb-2" required placeholder="Point Kontribusi">

            </div>
            <div class="card-footer text-center">
                <a href="{{url()->previous()}}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
