@extends('admin.template')
@section('title')
<h3 class="font-weight-bold">Pengguna</h3>
@endsection
@section('content')
<div class="row">
    <div class="card shadow p-4 col-sm-12">
            <div class="">
                <a href="/admin/pengguna/create" class="mx-1 btn btn-primary px-5 mb-2">Tambah</a>
            </div>
            <!-- <label class="col-sm-1 mb-2">Filter : </label>
            <div class="col-sm-2 mb-2">
                <select id="filterJabatan" class="form-control mb-2">
                    <option value="">-- Semua Jabatan --</option>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->nama_jabatan }}">{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2 mb-2">
                <select id="filterDivisi" class="form-control mb-2">
                    <option value="">-- Semua Divisi --</option>
                    @foreach($divisi as $d)
                        <option value="{{ $d->nama_divisi }}">{{ $d->nama_divisi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2 mb-2">
                <select id="filterKomisariat" class="form-control mb-2">
                    <option value="">-- Semua Komisariat --</option>
                    @foreach($komisariat as $k)
                        <option value="{{ $k->nama_komisariat }}">{{ $k->nama_komisariat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2 mb-2">
                <select id="filterPeran" class="form-control mb-2">
                    <option value="">-- Semua Peran --</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Pimpinan">Pimpinan</option>
                    <option value="Pengelola">Pengelola</option>
                    <option value="Pengguna">Pengguna</option>
                </select>
            </div> -->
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
                            <th class="text-center align-middle">Nama</th>
                            <th class="text-center align-middle">NIM</th>
                            <th class="text-center align-middle">Jenis Kelamin</th>
                            <th class="text-center align-middle">No. Telepon (WA)</th>
                            <th class="text-center align-middle">Alamat</th>
                            <th class="text-center align-middle">Jabatan</th>
                            <th class="text-center align-middle">Divisi</th>
                            <th class="text-center align-middle">Komisariat</th>
                            <th class="text-center align-middle">Peran</th>
                            <th class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center align-middle">{{$loop->iteration}}</td>
                            <td class="text-center align-middle">{{$row->nama}}</td>
                            <td class="text-center align-middle">{{$row->nim}}</td>
                            <td class="text-center align-middle">{{$row->jenis_kelamin}}</td>
                            <td class="text-center align-middle">{{$row->no_telepon}}</td>
                            <td class="text-center align-middle">{{$row->alamat}}</td>
                            <td class="text-center align-middle">{{$row->jabatan->nama_jabatan}}</td>
                            <td class="text-center align-middle">{{$row->divisi ? $row->divisi->nama_divisi : '-' }}</td>
                            <td class="text-center align-middle">{{$row->komisariat ? $row->komisariat->nama_komisariat : '-' }}</td>
                            <td class="text-center align-middle">{{$row->peran}}</td>
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center">
                                    @if($row->peran == 'Pengguna')
                                        <a href="/admin/logbook/{{$row->id}}" class="mx-1 btn btn-info">Logbook</a>
                                    @endif
                                    <a href="/admin/pengguna/{{$row->id}}/edit" class="mx-1 btn btn-warning">Ubah</a>
                                    <form action="/admin/pengguna/{{$row->id}}" method="POST"
                                        onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('delete')
                                        <button class="mx-1 btn btn-danger" type="submit">Hapus</button>
                                    </form>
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
