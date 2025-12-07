<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Ruang Kerja GenBI Riau</title>
    <style>
        @page {
            margin: 0cm;
        }

        body {
            font-family: Tahoma, sans-serif;
            background-image: url("{{ public_path('assets/images/Template GenBI.png') }}");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center top;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            vertical-align: middle;
        }

        .ttd {
            margin-top: 40px;
            float: right;
            text-align: center;
            font-size: 12px;
        }

        .content {
            margin: 4cm 2cm 2cm 2cm;
        }

    </style>
</head>

<body>
    <div class="content">
        <h5 style="text-align:center">Laporan Agenda</h5>
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th scope="row" style="width: 30%">Penanggung Jawab</th>
                    <td style="line-height:1.6;">{{ $agenda->pengguna->nama }}</td>
                </tr>
                <tr>
                    <th scope="row" style="width: 30%">Judul Agenda</th>
                    <td style="line-height:1.6;">{{ $agenda->judul_agenda }}</td>
                </tr>
                <tr>
                    <th scope="row">Tanggal & Waktu</th>
                    <td style="line-height:1.6;">
                        {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }},
                        {{ \Carbon\Carbon::parse($agenda->jam_mulai)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($agenda->jam_selesai)->format('H:i') }} WIB
                    </td>
                </tr>
                <tr>
                    <th scope="row">Agenda Khusus</th>
                    <td style="line-height:1.6;">Divisi {{ $agenda->divisi->nama_divisi }} - Komisariat {{ $agenda->komisariat->nama_komisariat }}</td>
                </tr>
                <tr>
                    <th scope="row">Lokasi</th>
                    <td style="line-height:1.6;">@php $lokasi = json_decode($agenda->lokasi) @endphp {{ $lokasi->nama_lokasi}} - {{ $lokasi->alamat}}</td>
                </tr>
            </tbody>
        </table>

        <table class="table table-hover display expandable-table" id="dataTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Komisariat</th>
                    <th>Divisi</th>
                    <th>Datang</th>
                    <th>Pulang</th>
                    <th>Kontribusi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logbook as $l)
                <tr>
                    <td style="text-align:center">{{$loop->iteration}}</td>
                    <td style="text-align:center">{{$l->pengguna->nama}}</td>
                    <td style="text-align:center">{{$l->pengguna->komisariat->nama_komisariat}}</td>
                    <td style="text-align:center">{{$l->pengguna->divisi->nama_divisi}}</td>
                    <td style="text-align:center">{{ \Carbon\Carbon::parse($l->jam_datang)->format('H:i') }}</td>
                    <td style="text-align:center">
                        {{ $l->jam_pulang ? \Carbon\Carbon::parse($l->jam_pulang)->format('H:i') : '-' }}</td>
                    <td style="text-align:center">{{$l->kontribusi->nama_kontribusi ?? '-' }} -
                        {{$l->kontribusi->point_kontribusi ?? '-' }}</td>
                    <td style="text-align:center">{{$l->keterangan ?? '-'}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="ttd">
            Pekanbaru, {{ \Carbon\Carbon::parse($date)->format('d M Y') }} <br>
            {{Auth::user()->jabatan->nama_jabatan}} GenBI Provinsi Riau,<br><br><br><br>
            {{ Auth::user()->nama }}
        </div>
    </div>
</body>

</html>
