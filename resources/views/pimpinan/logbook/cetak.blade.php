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

        th, td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
            vertical-align: middle;
        }

        .ttd {
            margin-top: 40px;
            float: right;
            text-align: center;
            font-size: 12px;
        }
        .content{
            margin: 4cm 2cm 2cm 2cm;
        }
    </style>
</head>

<body>
    <div class="content">
        <h5 style="text-align:center">Laporan Logbook Anggota</h5>
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th scope="row" style="width: 30%">Nama</th>
                    <td>{{ $pengguna->nama }} ({{ $pengguna->nim }}) - {{ $pengguna->jabatan->nama_jabatan }}</td>
                </tr>
                <tr>
                    <th scope="row" style="width: 30%">Divisi / Komisariat</th>
                    <td>{{ $pengguna->divisi->nama_divisi }} / {{ $pengguna->komisariat->nama_komisariat }}</td>
                </tr>
            </tbody>
        </table>  

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Agenda</th>
                    <th>Tanggal</th>
                    <th>Datang</th>
                    <th>Pulang</th>
                    <th>Kontribusi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->agenda->judul_agenda }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->agenda->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->jam_datang)->format('H:i') }}</td>
                    <td>{{ $row->jam_pulang ? \Carbon\Carbon::parse($row->jam_pulang)->format('H:i') : '-' }}</td>
                    <td>{{ $row->kontribusi->nama_kontribusi ?? '-' }} - {{ $row->kontribusi->point_kontribusi ?? 0 }}</td>
                    <td>{{ $row->keterangan ?? '-' }}</td>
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
