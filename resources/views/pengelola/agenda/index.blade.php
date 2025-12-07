@extends('pengelola.template')
@section('title')
<h3 class="font-weight-bold">Agenda</h3>
@endsection
@section('content')
<div class="row">
    <div class="card shadow p-4 col-sm-12">
            <div class="">
                <a href="/pengelola/agenda/create" class="mx-1 btn btn-primary px-5 mb-2">Tambah</a>
            </div>
            @if(session('berhasil'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{session('berhasil')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            @if(session('gagal'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{session('gagal')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover display expandable-table" id="dataTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle">No</th>
                            <th class="text-center align-middle">Tanggal & Waktu</th>
                            <th class="text-center align-middle">Penanggung Jawab</th>
                            <th class="text-center align-middle">Judul Agenda</th>
                            <th class="text-center align-middle">Komisariat</th>
                            <th class="text-center align-middle">Divisi</th>
                            <th class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center align-middle">{{$loop->iteration}}</td>
                            <td class="text-center align-middle">
                                {{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }},
                                {{ \Carbon\Carbon::parse($row->jam_mulai)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($row->jam_selesai)->format('H:i') }} WIB
                            </td>
                            <td class="text-center align-middle">{{$row->pengguna->nama}}</td>
                            <td class="text-center align-middle">{{$row->judul_agenda}}</td>
                            <td class="text-center align-middle">{{$row->komisariat->nama_komisariat}}</td>
                            <td class="text-center align-middle">{{$row->divisi->nama_divisi}}</td>
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center">
                                    <a href="/pengelola/agenda/{{$row->id}}" class="mx-1 btn btn-info">Detail</a>
                                    @if(Auth::user()->id == $row->id_pengguna)
                                        <a href="/pengelola/agenda/{{$row->id}}/edit" class="mx-1 btn btn-warning">Ubah</a>
                                    <form action="/pengelola/agenda/{{$row->id}}" method="POST"
                                        onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('delete')
                                        <button class="mx-1 btn btn-danger" type="submit">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

    </div>
</div>

@endsection
