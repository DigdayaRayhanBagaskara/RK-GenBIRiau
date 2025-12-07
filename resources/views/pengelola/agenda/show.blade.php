@extends('pengelola.template')

@section('title')
<h3 class="font-weight-bold">Agenda</h3>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="card px-4 shadow col-sm-12">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-sm-2 mb-2">
                    <a href="/pengelola/agenda" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="col-sm-8 text-center">
                    <strong style="font-size: larger;">Detail Agenda {{ $agenda->judul_agenda }}</strong>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-sm-6 table-responsive mb-2">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th scope="row" style="width: 30%">Penanggung Jawab</th>
                                <td style="line-height:1.6;" class="text-wrap">{{ $agenda->pengguna->nama }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Tanggal & Waktu</th>
                                <td style="line-height:1.6;" class="text-wrap">
                                    {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }},
                                    {{ \Carbon\Carbon::parse($agenda->jam_mulai)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($agenda->jam_selesai)->format('H:i') }} WIB
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Agenda Khusus</th>
                                <td style="line-height:1.6;" class="text-wrap">Divisi {{ $agenda->divisi->nama_divisi }} - Komisariat {{ $agenda->komisariat->nama_komisariat }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Lokasi</th>
                                <td style="line-height:1.6;" class="text-wrap">@php $lokasi = json_decode($agenda->lokasi) @endphp {{ $lokasi->nama_lokasi}} - {{ $lokasi->alamat}}</td>
                            </tr>
                            <tr>
                                <th scope="row">Radius</th>
                                <td style="line-height:1.6;" class="text-wrap">{{ $agenda->radius }} meter</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-sm-6">
                    <div style="height: 320px; overflow: hidden; border-radius: 8px;">
                        @php
                            $lokasi = json_decode($agenda->lokasi);
                        @endphp

                        <iframe
                            src="https://maps.google.com/maps?q={{ $lokasi->latitude }},{{ $lokasi->longitude }}&hl=id&z=16&output=embed"
                            width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen loading="lazy">
                        </iframe>

                    </div>

                </div>
            </div>
        </div>

        <div class="card-header text-center font-weight-bold" style="font-size: larger;">Presensi</div>
        
        <div class="card-body">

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
                            <th class="text-center align-middle">Komisariat</th>
                            <th class="text-center align-middle">Divisi</th>
                            <th class="text-center align-middle">Datang</th>
                            <th class="text-center align-middle">Pulang</th>
                            <th class="text-center align-middle">Kontribusi</th>
                            <th class="text-center align-middle">Keterangan</th>
                            <th class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logbook as $l)
                        <tr>
                            <td class="text-center align-middle">{{$loop->iteration}}</td>
                            <td class="text-center align-middle">{{$l->pengguna->nama}}</td>
                            <td class="text-center align-middle">{{$l->pengguna->komisariat->nama_komisariat}}</td>
                            <td class="text-center align-middle">{{$l->pengguna->divisi->nama_divisi}}</td>
                            <td class="text-center align-middle">{{ \Carbon\Carbon::parse($l->jam_datang)->format('H:i') }}</td>
                            <td class="text-center align-middle">{{ $l->jam_pulang ? \Carbon\Carbon::parse($l->jam_pulang)->format('H:i') : '-' }}</td>
                            <td class="text-center align-middle">{{$l->kontribusi->nama_kontribusi ?? '-' }} - {{$l->kontribusi->point_kontribusi ?? '-' }}</td>
                            <td class="text-center align-middle">{{$l->keterangan ?? '-'}}</td>
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center">
                                    <a href="/pengelola/logbook/{{$l->id_pengguna}}" class="mx-1 btn btn-info">Detail</a>
                                    <form action="/pengelola/logbook/{{$l->id}}" method="POST"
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

</div>
<script>
    // 🌍 Simpan lokasi sekali saat halaman dimuat
    let lokasiTersedia = false;

    document.addEventListener("DOMContentLoaded", function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                lokasiTersedia = true;
                console.log("📍 Lokasi tersedia:", position.coords.latitude, position.coords.longitude);
            }, function(error) {
                console.warn("⚠️ Gagal mendeteksi lokasi:", error.message);
            }, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        } else {
            alert("Browser tidak mendukung geolokasi.");
        }
    });

    // 🟢 Validasi saat submit absen datang
    document.getElementById("absenForm")?.addEventListener("submit", function(e) {
        const lat = document.getElementById('latitude').value;
        const lon = document.getElementById('longitude').value;

        if (!lat || !lon || !lokasiTersedia) {
            e.preventDefault();
            alert("📍 Lokasi belum terdeteksi. Silakan tunggu beberapa detik lalu klik tombol lagi.");
        }
    });

    // 🔵 Deteksi lokasi saat modal absen pulang dibuka
    document.addEventListener('DOMContentLoaded', function () {
        $('#exampleModal').on('shown.bs.modal', function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('pulang_latitude').value = position.coords.latitude;
                    document.getElementById('pulang_longitude').value = position.coords.longitude;
                    console.log("📍 Lokasi Pulang:", position.coords.latitude, position.coords.longitude);
                }, function(error) {
                    alert("Gagal mendeteksi lokasi pulang: " + error.message);
                });
            } else {
                alert("Browser tidak mendukung geolokasi.");
            }
        });
    });

    // ⏳ Countdown Timer
    const countdownEl = document.getElementById("countdown");

    if (countdownEl) {
        const target = new Date(countdownEl.getAttribute("data-target"));

        const updateCountdown = () => {
            const now = new Date();
            const distance = target - now;

            if (distance <= 0) {
                countdownEl.innerHTML = "⏳ Waktu sudah habis!";
                return;
            }

            const h = Math.floor((distance / (1000 * 60 * 60)) % 24);
            const m = Math.floor((distance / (1000 * 60)) % 60);
            const s = Math.floor((distance / 1000) % 60);

            countdownEl.innerHTML = `${h}j ${m}m ${s}d`;
            requestAnimationFrame(updateCountdown);
        };

        updateCountdown();
    }
</script>

@endsection

