@extends('pengelola.template')

@section('title')
<h3 class="font-weight-bold">Agenda</h3>
@endsection

@section('content')
@php
    $lokasiData = is_array($agenda->lokasi) ? $agenda->lokasi : json_decode($agenda->lokasi, true);
@endphp

<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
        @if(session('gagal'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('gagal') }}
            <button type="button" class="btn btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <form method="POST" action="/pengelola/agenda/{{ $agenda->id }}">
            @csrf
            @method('put')

            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Ubah Data</div>
            <div class="card-body">

                <div class="mb-2">Penanggung Jawab</div>
                <input disabled value="{{ $agenda->pengguna->nama }}" class="form-control mb-2">

                <hr>
                <div class="mb-2">Tanggal dan Waktu Agenda</div>
                <input type="date" name="tanggal" value="{{ \Carbon\Carbon::parse($agenda->tanggal)->format('Y-m-d') }}" class="form-control mb-2" required>

                <div class="row">
                    <div class="col-sm-6">
                        <input type="time" name="jam_mulai" value="{{ \Carbon\Carbon::parse($agenda->jam_mulai)->format('H:i') }}" class="form-control mb-2" required>
                    </div>
                    <div class="col-sm-6">
                        <input type="time" name="jam_selesai" value="{{ \Carbon\Carbon::parse($agenda->jam_selesai)->format('H:i') }}" class="form-control mb-2" required>
                    </div>
                </div>

                <hr>
                <div class="mb-2">Informasi Agenda</div>
                <input type="text" name="judul_agenda" value="{{ $agenda->judul_agenda }}" maxlength="255" class="form-control mb-2" required placeholder="Judul Agenda">

                @if(Auth::user()->id_divisi == 1)
                <select name="id_komisariat" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Komisariat --</option>
                    @foreach($komisariat as $k)
                        <option value="{{ $k->id }}" {{ $agenda->id_komisariat == $k->id ? 'selected' : '' }}>{{ $k->nama_komisariat }}</option>
                    @endforeach
                </select>
                @else
                    <input type="text" readonly value="{{$agenda->komisariat->nama_komisariat}}" name="id_komisariat" class="form-control mb-2" required>
                @endif

                @if(Auth::user()->id_divisi == 1)
                <select name="id_divisi" class="form-control mb-2" required>
                    <option value="">-- Silahkan Pilih Divisi --</option>
                    @foreach($divisi as $d)
                        <option value="{{ $d->id }}" {{ $agenda->id_divisi == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                    @endforeach
                </select>
                @else
                    <input type="text" readonly value="{{$agenda->divisi->nama_divisi}}" name="id_divisi" class="form-control mb-2" required>
                @endif

                

                <div class="mb-2 position-relative input-group">
                    <input type="text" name="lokasi" id="lokasiInput" value="{{ $lokasiData['nama_lokasi'] ?? '' }} - {{ $lokasiData['alamat'] ?? '' }}" maxlength="255" class="form-control" required placeholder="Cari Lokasi">
                    <button type="button" class="btn btn-outline-secondary" id="clearLokasiBtn" title="Hapus lokasi">&times;</button>
                    <ul id="lokasiList" class="list-group position-absolute" style="z-index: 1000; width: 100%; top: 100%;"></ul>
                </div>

                <input type="hidden" name="id_lokasi" id="id_lokasi" value="{{ $lokasiData['id_lokasi'] ?? '' }}">
                <input type="hidden" name="nama_lokasi" id="nama_lokasi" value="{{ $lokasiData['nama_lokasi'] ?? '' }}">
                <input type="hidden" name="alamat" id="alamat" value="{{ $lokasiData['alamat'] ?? '' }}">
                <input type="hidden" name="latitude" id="latitude" value="{{ $lokasiData['latitude'] ?? '' }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ $lokasiData['longitude'] ?? '' }}">

                <input type="text" name="radius" value="{{ $agenda->radius }}" class="form-control mb-2" required placeholder="Radius (meter)">

                <hr>
                <div class="mb-2">Preview Lokasi</div>
                <div style="height: 300px; overflow: hidden; border-radius: 8px;">
                    <iframe id="previewMap" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>

            </div>
            <div class="card-footer text-center">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const lokasiInput = document.getElementById('lokasiInput');
    const lokasiList = document.getElementById('lokasiList');
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const id_lokasi = document.getElementById('id_lokasi');
    const nama_lokasi = document.getElementById('nama_lokasi');
    const alamat = document.getElementById('alamat');
    const iframe = document.getElementById('previewMap');

    function updateMap(lat, lng) {
        iframe.src = `https://maps.google.com/maps?q=${lat},${lng}&hl=id&z=16&output=embed`;
    }

    function setLocationFields(data) {
        latitude.value = data.latitude;
        longitude.value = data.longitude;
        id_lokasi.value = data.id_lokasi;
        nama_lokasi.value = data.nama_lokasi;
        alamat.value = data.alamat;
        lokasiInput.value = `${data.nama_lokasi} - ${data.alamat}`;
        updateMap(data.latitude, data.longitude);
    }

    // Set iframe dari data awal
    document.addEventListener('DOMContentLoaded', function () {
        if (latitude.value && longitude.value) {
            updateMap(latitude.value, longitude.value);
        }
    });

    lokasiInput.addEventListener('input', function () {
        const query = this.value;
        lokasiList.innerHTML = '';
        if (query.length < 3) return;

        fetch(`/pengelola/api/search-place?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                lokasiList.innerHTML = '';
                if (!data.places) return;

                data.places.forEach(place => {
                    const item = document.createElement('li');
                    item.className = 'list-group-item list-group-item-action';
                    item.style.cursor = 'pointer';
                    item.textContent = `${place.displayName.text} - ${place.formattedAddress}`;
                    item.onclick = function () {
                        setLocationFields({
                            id_lokasi: place.id,
                            nama_lokasi: place.displayName.text,
                            alamat: place.formattedAddress,
                            latitude: place.location.latitude,
                            longitude: place.location.longitude,
                        });
                        lokasiList.innerHTML = '';
                    };
                    lokasiList.appendChild(item);
                });
            });
    });

    document.getElementById('clearLokasiBtn').addEventListener('click', () => {
        lokasiInput.value = '';
        lokasiList.innerHTML = '';
        latitude.value = '';
        longitude.value = '';
        id_lokasi.value = '';
        nama_lokasi.value = '';
        alamat.value = '';
        iframe.src = '';
    });
</script>
@endsection
