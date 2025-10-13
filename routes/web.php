<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Landingpage');
});

Route::get('/admin', function () {
    return view('admin/dashboard');
});

Route::get('/admin/buku', function () {
    return view('admin/buku/index');
}); 
Route::get('/buku/tambah-buku', function () {
    return view('buku/create');
}); 

Route::resource('buku', BukuController::class);


