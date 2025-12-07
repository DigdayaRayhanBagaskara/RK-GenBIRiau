@extends('admin.template')

@section('title')
<h3 class="font-weight-bold">Pengguna</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
        <form method="POST" action="/admin/pengguna">
            @csrf
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Tambah Data</div>
            <div class="card-body">

                <input type="text" name="nama" class="form-control mb-2" required placeholder="Nama" value="{{ old('nama') }}">

                <input type="text" name="nim" class="form-control mb-2" required placeholder="NIM" value="{{ old('nim') }}">

                <select name="jenis_kelamin" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>

                <input type="text" name="no_telepon" class="form-control mb-2" required placeholder="No. Telepon (WA)" value="{{ old('no_telepon') }}">

                <textarea rows="10" name="alamat" class="form-control mb-2" required placeholder="Alamat">{{ old('alamat') }}</textarea>

                <hr>

                <select name="id_jabatan" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Jabatan --</option>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->id }}" {{ old('id_jabatan') == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>

                <select name="id_divisi" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Divisi --</option>
                    @foreach($divisi as $d)
                        <option value="{{ $d->id }}" {{ old('id_divisi') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                    @endforeach
                </select>

                <select name="id_komisariat" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Komisariat --</option>
                    @foreach($komisariat as $k)
                        <option value="{{ $k->id }}" {{ old('id_komisariat') == $k->id ? 'selected' : '' }}>{{ $k->nama_komisariat }}</option>
                    @endforeach
                </select>

                <hr>

                <input type="password" name="password" class="form-control mb-2" required placeholder="Password">

                <input type="password" name="konfirmasi_password" class="form-control mb-2" required placeholder="Konfirmasi Password">

                <select name="peran" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Peran --</option>
                    <option value="Pengguna" {{ old('peran') == 'Pengguna' ? 'selected' : '' }}>Pengguna</option>
                    <option value="Pengelola" {{ old('peran') == 'Pengelola' ? 'selected' : '' }}>Pengelola</option>
                    <option value="Pimpinan" {{ old('peran') == 'Pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                    <option value="Administrator" {{ old('peran') == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                </select>

            </div>

            <div class="card-footer text-center">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
