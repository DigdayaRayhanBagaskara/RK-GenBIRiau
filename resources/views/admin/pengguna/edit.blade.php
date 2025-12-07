@extends('admin.template')

@section('title')
<h3 class="font-weight-bold">Pengguna</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
        <form method="POST" action="/admin/pengguna/{{$pengguna->id}}">
            @csrf
            @method('put')
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Ubah Data</div>
            <div class="card-body">

                <input type="text" name="nama" value="{{ $pengguna->nama }}" class="form-control mb-2" required placeholder="Nama">

                <input type="text" name="nim" value="{{ $pengguna->nim }}" readonly class="form-control mb-2" required placeholder="NIM">

                <select name="jenis_kelamin" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ $pengguna->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $pengguna->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>

                <input type="text" name="no_telepon" value="{{ $pengguna->no_telepon }}" class="form-control mb-2" required placeholder="No. Telepon (WA)">

                <textarea rows="10" name="alamat" class="form-control mb-2" required placeholder="Alamat">{{ $pengguna->alamat }}</textarea>

                <hr>

                <select name="id_jabatan" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Jabatan --</option>
                    @foreach($jabatan as $j)
                    <option value="{{ $j->id }}" {{ $pengguna->id_jabatan == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>

                <select name="id_divisi" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Divisi --</option>
                    @foreach($divisi as $d)
                    <option value="{{ $d->id }}" {{ $pengguna->id_divisi == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                    @endforeach
                </select>

                <select name="id_komisariat" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Komisariat --</option>
                    @foreach($komisariat as $k)
                    <option value="{{ $k->id }}" {{ $pengguna->id_komisariat == $k->id ? 'selected' : '' }}>{{ $k->nama_komisariat }}</option>
                    @endforeach
                </select>

                <hr>

                <input type="password" name="password" class="form-control mb-2" placeholder="Password (kosongkan jika tidak diubah)">

                <input type="password" name="konfirmasi_password" class="form-control mb-2" placeholder="Konfirmasi Password (kosongkan jika tidak diubah)">

                <select name="peran" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Peran --</option>
                    <option value="Administrator" {{ $pengguna->peran == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="Pimpinan" {{ $pengguna->peran == 'Pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                    <option value="Pengelola" {{ $pengguna->peran == 'Pengelola' ? 'selected' : '' }}>Pengelola</option>
                    <option value="Pengguna" {{ $pengguna->peran == 'Pengguna' ? 'selected' : '' }}>Pengguna</option>
                </select>

            </div>

            <div class="card-footer text-center">
                <a href="{{url()->previous()}}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
