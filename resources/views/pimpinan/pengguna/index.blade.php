@extends('pimpinan.template')
@section('title')
<h3 class="font-weight-bold">Pengguna</h3>
@endsection
@section('content')
<div class="row">
    <div class="card shadow p-4 col-sm-12">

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
                        <td class="text-center align-middle">
                            {{$row->komisariat ? $row->komisariat->nama_komisariat : '-' }}</td>
                        <td class="text-center align-middle">{{$row->peran}}</td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center">
                                @if($row->peran == 'Pengguna')
                                <a href="/pimpinan/logbook/{{$row->id}}" class="mx-1 btn btn-info">Logbook</a>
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
