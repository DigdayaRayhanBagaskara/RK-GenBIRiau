@extends('admin.template')
@section('title')
<h3 class="font-weight-bold">Pengaturan - Komisariat</h3>
@endsection
@section('content')
<div class="row">
    <div class="card shadow p-4 col-sm-12">
            <div class="">
                <a href="/admin/komisariat/create" class="mx-1 btn btn-primary px-5 mb-2">Tambah</a>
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
                            <th class="text-center align-middle">Nama Komisariat</th>
                            <th class="text-center align-middle">Lokasi</th>
                            <th class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center align-middle">{{$loop->iteration}}</td>
                            <td class="text-center align-middle">{{$row->nama_komisariat}}</td>
                            <td class="text-center align-middle">{{$row->lokasi}}</td>
                            <td class="text-center align-middle">
                                @if($row->id == 1)
                                    -- Tidak Ada Aksi --
                                @else
                                    <div class="d-flex justify-content-center">
                                        <a href="/admin/komisariat/{{$row->id}}/edit" class="mx-1 btn btn-warning">Ubah</a>
                                        <form action="/admin/komisariat/{{$row->id}}" method="POST"
                                            onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('delete')
                                            <button class="mx-1 btn btn-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

    </div>
</div>

@endsection
