@extends('pimpinan.template')
@section('title')
<h3 class="font-weight-bold">Hallo {{Auth::user()->level}}! {{Auth::user()->nama}}</h3>
<h6 class="font-weight-normal mb-0">Selamat datang di Aplikasi <b> Ruang Kerja GenBI Riau!</b> Semoga harimu
    menyenangkan.</h6>
@endsection
@section('content')
<div class="row">
    <!-- <div class="col-md-6 grid-margin stretch-card">
        <div class="card tale-bg">
            <div class="card-people mt-auto">
                <img src="/assets/images/dashboard/people.svg" alt="people">
                <div class="weather-info">
                    <div class="d-flex">
                        <div>
                            <h2 class="mb-0 font-weight-normal"><i class="icon-sun mr-2"></i>31<sup><sup>o</sup> C</sup>
                            </h2>
                        </div>
                        <div class="ml-2">
                            <h4 class="location font-weight-normal">Pekanbaru</h4>
                            <h6 class="font-weight-normal">Indonesia</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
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
                    <div class="col-sm-3 mb-4 stretch-card transparent">
                        <div class="card card-light-danger">
                            <div class="card-body">
                                <p class="mb-4">Total Anggota</p>
                                <p class="fs-30 mb-2">{{$total_anggota}}</p>
                                <p>Pengguna</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <div class="row"> -->
    <!-- <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <p class="card-title">Statistik Logbook Anggota</p>
                <div class="d-flex flex-wrap mb-5">
                    <div class="mr-5 mt-3">
                        <p class="text-muted">Offline</p>
                        <h3 class="text-primary fs-30 font-weight-medium">12.3k</h3>
                    </div>
                    <div class="mr-5 mt-3">
                        <p class="text-muted">Online</p>
                        <h3 class="text-primary fs-30 font-weight-medium">14k</h3>
                    </div>
                    <div class="mr-5 mt-3">
                        <p class="text-muted">Bulan Ini</p>
                        <h3 class="text-primary fs-30 font-weight-medium">71.56%</h3>
                    </div>
                    <div class="mt-3">
                        <p class="text-muted">Total Seluruhnya</p>
                        <h3 class="text-primary fs-30 font-weight-medium">34040</h3>
                    </div>
                </div>
                <canvas id="order-chart"></canvas>
            </div>
        </div>
    </div> -->
    
    <!-- <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Daftar Yang Harus Dilakukan!</h4>
                <div class="list-wrapper pt-2">
                    <ul class="d-flex flex-column-reverse todo-list todo-list-custom">
                        <li>
                            <div class="form-check form-check-flat">
                                <label class="form-check-label">
                                    <input class="checkbox" type="checkbox">
                                    Meeting with Urban Team
                                </label>
                            </div>
                            <i class="remove ti-close"></i>
                        </li>
                        <li class="completed">
                            <div class="form-check form-check-flat">
                                <label class="form-check-label">
                                    <input class="checkbox" type="checkbox" checked>
                                    Duplicate a project for new customer
                                </label>
                            </div>
                            <i class="remove ti-close"></i>
                        </li>
                        <li>
                            <div class="form-check form-check-flat">
                                <label class="form-check-label">
                                    <input class="checkbox" type="checkbox">
                                    Project meeting with CEO
                                </label>
                            </div>
                            <i class="remove ti-close"></i>
                        </li>
                        <li class="completed">
                            <div class="form-check form-check-flat">
                                <label class="form-check-label">
                                    <input class="checkbox" type="checkbox" checked>
                                    Follow up of team zilla
                                </label>
                            </div>
                            <i class="remove ti-close"></i>
                        </li>
                        <li>
                            <div class="form-check form-check-flat">
                                <label class="form-check-label">
                                    <input class="checkbox" type="checkbox">
                                    Level up for Antony
                                </label>
                            </div>
                            <i class="remove ti-close"></i>
                        </li>
                    </ul>
                </div>
                <div class="add-items d-flex mb-0 mt-2">
                    <input type="text" class="form-control todo-list-input" placeholder="Add new task">
                    <button class="add btn btn-icon text-primary todo-list-add-btn bg-transparent"><i
                            class="icon-circle-plus"></i></button>
                </div>
            </div>
        </div>
    </div> -->
<!-- </div> -->

@endsection
