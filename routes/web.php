<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\CategoryController;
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
// Route::get('/admin/mahasiwa', function () {
//     return view('admin/mahasiswa/index');
// }); 
// Route::get('/buku/tambah-buku', function () {
//     return view('buku/create');
// }); 
// Route::get('/mahasiswa/tambah-mahasiswa', function () {
//     return view('mahasiswa/create');
// }); 

Route::resource('buku', BukuController::class);
Route::resource('category', CategoryController::class);


