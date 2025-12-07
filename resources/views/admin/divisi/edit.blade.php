@extends('admin.template')

@section('title')
<h3 class="font-weight-bold">Pengaturan - Divisi</h3>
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
        <form method="POST" action="/admin/divisi/{{$divisi->id}}">
            @csrf
            @method('put')
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Ubah Data</div>
            <div class="card-body">

                <input type="text" name="nama_divisi" readonly value="{{$divisi->nama_divisi}}" class="form-control mb-2" required placeholder="Nama Divisi">

                <textarea name="deskripsi" rows="3" class="form-control mb-2" required placeholder="Deskripsi">{{$divisi->deskripsi}}</textarea>

            </div>
            <div class="card-footer text-center">
                <a href="{{url()->previous()}}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
