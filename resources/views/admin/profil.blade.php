@extends('admin.template')

@section('title')
<h3 class="font-weight-bold">Profil</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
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
        <form method="POST" action="/admin/profil/{{Auth::user()->id}}">
            @csrf
            @method('put')
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Ubah Data</div>
            <div class="card-body">

                <input type="text" name="nama" value="{{ Auth::user()->nama }}" class="form-control mb-2" required placeholder="Nama">

                <input type="text" name="nim" value="{{ Auth::user()->nim }}" readonly class="form-control mb-2" required placeholder="NIM">

                <select name="jenis_kelamin" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ Auth::user()->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ Auth::user()->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>

                <input type="text" name="no_telepon" value="{{ Auth::user()->no_telepon }}" class="form-control mb-2" required placeholder="No. Telepon (WA)">

                <textarea rows="10" name="alamat" class="form-control mb-2" required placeholder="Alamat">{{ Auth::user()->alamat }}</textarea>

                <hr>

                <select name="id_jabatan" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Jabatan --</option>
                    @foreach($jabatan as $j)
                    <option value="{{ $j->id }}" {{ Auth::user()->id_jabatan == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>

                <select name="id_divisi" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Divisi --</option>
                    @foreach($divisi as $d)
                    <option value="{{ $d->id }}" {{ Auth::user()->id_divisi == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                    @endforeach
                </select>

                <select name="id_komisariat" class="form-control mb-2">
                    <option value="">-- Silahkan Pilih Komisariat --</option>
                    @foreach($komisariat as $k)
                    <option value="{{ $k->id }}" {{ Auth::user()->id_komisariat == $k->id ? 'selected' : '' }}>{{ $k->nama_komisariat }}</option>
                    @endforeach
                </select>

                <hr>

                <input type="password" name="password" class="form-control mb-2" placeholder="Password (kosongkan jika tidak diubah)">

                <input type="password" name="konfirmasi_password" class="form-control mb-2" placeholder="Konfirmasi Password (kosongkan jika tidak diubah)">
                
                <input type="text" name="peran" readonly class="form-control mb-2" value="{{Auth::user()->peran}}" placeholder="Konfirmasi Password (kosongkan jika tidak diubah)">


            </div>

            <div class="card-footer text-center">
                <a href="{{url()->previous()}}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
