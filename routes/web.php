<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('auth.login');});
Route::get('/home', function () { return redirect('/admin');});

Route::prefix('admin')
    ->namespace('App\Http\Controllers\Admin')
    ->middleware(['auth', 'Admin'])
    ->group(function () {

        //Dashboard
        Route::get('/','DashboardController@index');

        Route::resource('/profil','ProfilController');
        
        //Pengguna
        Route::resource('/pengguna', 'PenggunaController');
        
        //Agenda
        Route::resource('/agenda', 'AgendaController');
        Route::get('/api/search-place', 'AgendaController@searchPlace');
        Route::post('/agenda/{agenda}/absen_datang', 'AgendaController@absen_datang');
        Route::post('/agenda/{agenda}/absen_pulang', 'AgendaController@absen_pulang'); 
        Route::get('/agenda/{agenda}/cetak', 'AgendaController@cetak');
        
        //Logbook
        Route::get('/logbook/{id}', 'LogbookController@show');
        Route::put('/logbook/{logbook}', 'LogbookController@update');
        Route::get('/logbook/{id}/cetak', 'LogbookController@cetak');

        //Pengaturan
            //Jabatan
            Route::resource('/jabatan', 'JabatanController');
            //Divisi
            Route::resource('/divisi', 'DivisiController');
            //Komisariat
            Route::resource('/komisariat', 'KomisariatController');
            //Kontribusi
            Route::resource('/kontribusi', 'KontribusiController');
});

Route::prefix('pimpinan')
    ->namespace('App\Http\Controllers\Pimpinan')
    ->middleware(['auth', 'Pimpinan'])
    ->group(function () {

        //Dashboard
        Route::get('/','DashboardController@index');

        Route::resource('/profil','ProfilController');
        
        //Pengguna
        Route::resource('/pengguna', 'PenggunaController');
        
        //Agenda
        Route::resource('/agenda', 'AgendaController');
        Route::get('/agenda/{agenda}/cetak', 'AgendaController@cetak');
        
        //Logbook
        Route::get('/logbook/{id}', 'LogbookController@show');
        Route::get('/logbook/{id}/cetak', 'LogbookController@cetak');
});

Route::prefix('pengelola')
    ->namespace('App\Http\Controllers\Pengelola')
    ->middleware(['auth', 'Pengelola'])
    ->group(function () {

        //Dashboard
        Route::get('/','DashboardController@index');

        Route::resource('/profil','ProfilController');
        
        //Agenda
        Route::resource('/agenda', 'AgendaController');
        Route::get('/api/search-place', 'AgendaController@searchPlace');
        
        //Logbook
        Route::get('/logbook/{id}', 'LogbookController@show');
        Route::put('/logbook/{logbook}', 'LogbookController@update');
});

Route::prefix('pengguna')
    ->namespace('App\Http\Controllers\Pengguna')
    ->middleware(['auth', 'Pengguna'])
    ->group(function () {

        //Dashboard
        Route::get('/','DashboardController@index');

        Route::resource('/profil','ProfilController');
        
        //Agenda
        Route::resource('/agenda', 'AgendaController');
        Route::get('/api/search-place', 'AgendaController@searchPlace');
        Route::post('/agenda/{agenda}/absen_datang', 'AgendaController@absen_datang');
        Route::post('/agenda/{agenda}/absen_pulang', 'AgendaController@absen_pulang'); 
        
        //Logbook
        Route::resource('/logbook', 'LogbookController');
});

Route::get('/search', \App\Http\Controllers\SearchController::class);

Auth::routes();
