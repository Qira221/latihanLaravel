<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\MahasiswaControler;

Route::get('/mahasiswa', [MahasiswaController::class,'index']);
Route::get('/mahasiswa', [MahasiswaController::class,'store']);