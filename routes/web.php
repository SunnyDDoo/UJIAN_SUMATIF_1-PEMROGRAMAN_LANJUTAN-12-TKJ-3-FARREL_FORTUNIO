<?php

use App\Http\Controllers\studentcontroller;
use Illuminate\Support\Facades\Route;

// route::get(uri:, action : function () {})
// itu formulanya biar kita bisa lebih mudah mengingat apa yang harus kita ketikan nanti 

//get untuk menampilkan data
//post untuk mengirim data
//put untuk mengubah data
//delete untuk menghapus data

Route::get('/', function () {
    return "selamat datang di aplikasi laravel";
});

//route grouping

// route::name('students.')->group(function () {
//     route::get('/students', function () {
//         return "ini adalah halaman siswa";
//     })->name('index');

//     route::get('/students/{id}', function ($id) {
//         return "ini adalah halaman siswa dengan ID: " . $id;
//     })->name('show');
// });

//route prefix
route::name('students.')->prefix('students')->group(function () {
    // route::get('/', function () {
    //     return "ini adalah halaman pengguna";
    // })->name('index');

    route::get('/', [studentcontroller::class, 'index'])->name('index'); //ini untuk gabung ke controllernya 

    // route::get('/{id}', function ($id) {
    //     return "ini adalah halaman pengguna dengan ID: " . $id;
    // })->name('show');
    route::get('/{id}', [studentcontroller::class, 'show'])->name('show'); //ini untuk gabung ke controllernya

}); 



