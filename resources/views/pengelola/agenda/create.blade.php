@extends('pengelola.template')

@section('title')
<h3 class="font-weight-bold">Agenda</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card p-4 shadow col-sm-6">
        @if(session('gagal'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('gagal') }}
            <button type="button" class="btn btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <form method="POST" action="/pengelola/agenda">
            @csrf
            <div class="card-header text-center font-weight-bold" style="font-size: larger;">Tambah Data</div>
            <div class="card-body">

                <div class="mb-2">Penanggung Jawab</div>
                <input disabled value="{{ Auth::user()->nama }}" class="form-control mb-2">

                <hr>
                <div class="mb-2">Tanggal dan Waktu Agenda</div>
                <input type="date" name="tanggal"
                    value="{{ old('tanggal', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                    class="form-control mb-2" required>

                <div class="row">
                    <div class="col-sm-6">
                        <input type="time" name="jam_mulai"
                            value="{{ old('jam_mulai', \Carbon\Carbon::now()->addHour()->format('H:00')) }}"
                            class="form-control mb-2" required>
                    </div>
                    <div class="col-sm-6">
                        <input type="time" name="jam_selesai"
                            value="{{ old('jam_selesai', \Carbon\Carbon::now()->addHours(2)->format('H:00')) }}"
                            class="form-control mb-2" required>
                    </div>
                </div>

                <hr>
                <div class="mb-2">Informasi Agenda</div>
                <input type="text" name="judul_agenda"
                    value="{{ old('judul_agenda') }}"
                    maxlength="255" class="form-control mb-2" required placeholder="Judul Agenda">

                @if(Auth::user()->id_komisariat == 1)
                    <select name="id_komisariat" class="form-control mb-2" required>
                        <option value="">-- Silahkan Pilih Komisariat --</option>
                        @foreach($komisariat as $k)
                        <option value="{{ $k->id }}" {{ old('id_komisariat') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_komisariat }} - {{ $k->lokasi }}
                        </option>
                        @endforeach
                    </select>
                @else
                    <input type="text" readonly value="{{Auth::user()->komisariat->nama_komisariat}}" name="id_komisariat" class="form-control mb-2" required>
                @endif

                @if(Auth::user()->id_divisi == 1)
                    <select name="id_divisi" class="form-control mb-2" required>
                        <option value="">-- Silahkan Pilih Divisi --</option>
                        @foreach($divisi as $d)
                        <option value="{{ $d->id }}" {{ old('id_divisi') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama_divisi }} - {{ $d->deskripsi }} 
                        </option>
                        @endforeach
                    </select>
                @else
                    <input type="text" readonly value="{{Auth::user()->divisi->nama_divisi}}" name="id_divisi" class="form-control mb-2" required>
                @endif

                <input type="text" name="radius" value="{{ old('radius') }}" class="form-control mb-2" required placeholder="Radius (meter)">

                <div class="mb-2 position-relative input-group">
                    <input type="text" name="lokasi" id="lokasiInput" value="{{ old('lokasi', '') }}" class="form-control" required placeholder="Lokasi">
                    <button type="button" class="btn btn-outline-secondary" id="clearLokasiBtn" title="Hapus lokasi">&times;</button>
                    <ul id="lokasiList" class="list-group position-absolute" style="z-index: 1000; width: 100%; top: 100%;"></ul>
                </div>

                <input type="hidden" name="id_lokasi" id="id_lokasi" value="{{ old('id_lokasi') }}">
                <input type="hidden" name="nama_lokasi" id="nama_lokasi" value="{{ old('nama_lokasi') }}">
                <input type="hidden" name="alamat" id="alamat" value="{{ old('alamat') }}">
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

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
    const clearLokasiBtn = document.getElementById('clearLokasiBtn');
    let debounceTimer;

    function updateMap(lat, lng) {
        iframe.src = `https://maps.google.com/maps?q=${lat},${lng}&hl=id&z=16&output=embed`;
    }

    function setLocationFields(place) {
        id_lokasi.value = place.id;
        nama_lokasi.value = place.displayName.text;
        alamat.value = place.formattedAddress;
        latitude.value = place.location.latitude;
        longitude.value = place.location.longitude;
        lokasiInput.value = `${place.displayName.text} - ${place.formattedAddress}`;
        updateMap(place.location.latitude, place.location.longitude);
    }

    window.addEventListener('DOMContentLoaded', function () {
        fetch(`/pengelola/api/search-place?q=Sekretariat GenBI Provinsi Riau`)
            .then(res => res.json())
            .then(data => {
                if (data.places && data.places.length > 0) {
                    setLocationFields(data.places[0]);
                }
            });
    });

    lokasiInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const query = this.value;

        if (query.length < 3) {
            lokasiList.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/pengelola/api/search-place?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    lokasiList.innerHTML = '';
                    if (!data.places) return;

                    data.places.forEach(place => {
                        const li = document.createElement('li');
                        li.classList.add('list-group-item', 'list-group-item-action');
                        li.style.cursor = 'pointer';
                        li.textContent = `${place.displayName.text} - ${place.formattedAddress}`;

                        li.addEventListener('click', function () {
                            setLocationFields(place);
                            lokasiList.innerHTML = '';
                        });

                        lokasiList.appendChild(li);
                    });
                });
        }, 300);
    });

    clearLokasiBtn.addEventListener('click', function () {
        lokasiInput.value = '';
        lokasiList.innerHTML = '';
        id_lokasi.value = '';
        nama_lokasi.value = '';
        alamat.value = '';
        latitude.value = '';
        longitude.value = '';
        iframe.src = '';
    });
</script>
@endsection
