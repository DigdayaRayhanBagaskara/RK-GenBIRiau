@extends('pengelola.template')
@section('title')
<h3 class="font-weight-bold">Logbook</h3>
@endsection
@section('content')
<div class="row">
    <div class="card shadow p-4 col-sm-12">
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
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-sm-2 mb-2">
                    <a href="/pengelola/pengguna" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="col-sm-8 text-center">
                    <strong style="font-size: larger;">Detail Logbook {{ $pengguna->nama_pengguna }}</strong>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-sm-8 table-responsive mb-2">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th scope="row" style="width: 30%">Nama</th>
                                <td style="line-height:1.6;" class="text-wrap">{{ $pengguna->nama }} ({{ $pengguna->nim }}) - {{ $pengguna->jabatan->nama_jabatan }}</td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 30%">Divisi / Komisariat</th>
                                <td style="line-height:1.6;" class="text-wrap">{{ $pengguna->divisi->nama_divisi }} / {{ $pengguna->komisariat->nama_komisariat }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover display expandable-table" id="dataTable">
                    <thead>                        <tr>
                            <th class="text-center align-middle">No</th>
                            <th class="text-center align-middle">Judul Agenda</th>
                            <th class="text-center align-middle">Tanggal</th>
                            <th class="text-center align-middle">Datang</th>
                            <th class="text-center align-middle">Pulang</th>
                            <th class="text-center align-middle">Kontribusi</th>
                            <th class="text-center align-middle">Keterangan</th>
                            <th class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center align-middle">{{$loop->iteration}}</td>
                            <td class="text-center align-middle">{{$row->agenda->judul_agenda}}</td>
                            <td class="text-center align-middle">
                                {{ \Carbon\Carbon::parse($row->agenda->tanggal)->translatedFormat('d F Y') }}
                            </td>
                            <td class="text-center align-middle">
                                {{ \Carbon\Carbon::parse($row->jam_datang)->format('H:i') }}</td>
                            <td class="text-center align-middle">
                                {{ $row->jam_pulang ? \Carbon\Carbon::parse($row->jam_pulang)->format('H:i') : '-' }}
                            </td>
                            <td class="text-center align-middle">{{$row->kontribusi->nama_kontribusi ?? '-' }} -
                                {{$row->kontribusi->point_kontribusi ?? 0}}</td>
                            <td class="text-center align-middle">{{$row->keterangan ?? '-'}}</td>
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center">
                                    <a href="/pengelola/agenda/{{$row->id_agenda}}" class="mx-1 btn btn-info">Detail</a>
                                    {{-- Tombol Ubah (hanya jika tanggal masih hari ini) --}}
                                    @if(\Carbon\Carbon::now()->isSameDay(\Carbon\Carbon::parse($row->agenda->tanggal)))
                                        <button type="button" class="btn btn-warning mx-1" data-toggle="modal"
                                            data-target="#exampleModal{{ $row->id }}">
                                            Ubah
                                        </button>

                                        <!-- Modal Ubah -->
                                        <div class="modal fade" id="exampleModal{{ $row->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel{{ $row->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form class="modal-content" action="/pengelola/logbook/{{$row->id}}" method="POST">
                                                    @csrf
                                                    @method('put')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel{{ $row->id }}">Ubah
                                                            Data
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span>&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <select name="id_kontribusi" class="form-control mb-2" required>
                                                            <option value="">-- Silahkan Pilih Kontribusi --</option>
                                                            @foreach($kontribusi as $k)
                                                            <option value="{{ $k->id }}"
                                                                {{ $row->id_kontribusi == $k->id ? 'selected' : '' }}>
                                                                {{ $k->nama_kontribusi }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                        <textarea name="keterangan" class="form-control mb-2" required
                                                            placeholder="Keterangan">{{ $row->keterangan }}</textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Tombol Hapus (jika waktu sekarang masih sebelum jam selesai agenda) --}}
                                    @if(\Carbon\Carbon::now()->lt(\Carbon\Carbon::parse($row->agenda->tanggal . ' ' .
                                    $row->agenda->jam_selesai)))
                                    <form action="/pengelola/logbook/{{ $row->id }}" method="POST"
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
</div>

@endsection
