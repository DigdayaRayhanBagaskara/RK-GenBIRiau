@extends('admin.template')

@section('title')
<h3 class="font-weight-bold">Pengaturan - Jabatan</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
        <form method="POST" action="/admin/jabatan/{{$jabatan->id}}">
            @csrf
            @method('put')
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Ubah Data</div>
            <div class="card-body">

                <input type="text" name="nama_jabatan" readonly class="form-control" value="{{ $jabatan->nama_jabatan }}" required placeholder="Nama Jabatan">

                <input type="text" name="deskripsi" class="form-control mt-2" value="{{ $jabatan->deskripsi }}" required placeholder="Deskripsi">

            </div>
            <div class="card-footer text-center">
                <a href="{{url()->previous()}}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
