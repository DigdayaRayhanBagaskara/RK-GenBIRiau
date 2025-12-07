@extends('pengelola.template')
@section('title')
<h3 class="font-weight-bold">Hallo {{Auth::user()->level}}! {{Auth::user()->nama}}</h3>
<h6 class="font-weight-normal mb-0">Selamat datang di Aplikasi <b> Ruang Kerja GenBI Riau!</b> Semoga harimu
    menyenangkan.</h6>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12 grid-margin transparent">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3 mb-4 stretch-card transparent">
                        <div class="card card-tale">
                            <div class="card-body">
                                <p class="mb-4">Agenda Hari Ini!</p>
                                <p class="fs-30 mb-2">{{$hari_ini}}</p>
                                <p>{{\Carbon\Carbon::now()->format('d F Y')}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-4 stretch-card transparent">
                        <div class="card card-dark-blue">
                            <div class="card-body">
                                <p class="mb-4">Agenda Bulan Ini!</p>
                                <p class="fs-30 mb-2">{{$bulan_ini}}</p>
                                <p>{{\Carbon\Carbon::now()->format('F Y')}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-4 stretch-card transparent">
                        <div class="card card-light-blue">
                            <div class="card-body">
                                <p class="mb-4">Total Seluruh Agenda!</p>
                                <p class="fs-30 mb-2">{{$seluruhnya}}</p>
                                <p>-</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
