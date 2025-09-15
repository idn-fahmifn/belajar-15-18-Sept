<?php

use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// tempat untuk mendefinisikan route

// output text
Route::get('login', function () {
    return "Ini adalah respon login";
});



Route::get('tujuan', function () {
    return view('folder.tujuan');
})->name('halaman-tujuan');

// route dengan parameter
// cara menjalankan : domain/mobil/[parameternya].
// paramternya wajib di definisikan
Route::get('mobil/{parameter}', function ($merk) {

    // return = mengembalikan respon
    return "Hallo saya punya mobil merknya : " . $merk;
});

// parameternya optional (tidak wajib) didefinisikan.
Route::get('motor/{param?}', function ($merk = 'Honda') {
    return "Hallo saya punya motor merknya : " . $merk;
});

// Route::get('kelas/laravel', function(){
//     return "Ini adalah kelas laravel ";
// });

// Route::get('kelas/mtcna', function(){
//     return "Ini adalah kelas mtcna ";
// });

// Membuat sebuh grup yang pada routenya memiliki sebuah kesamaan.

Route::prefix('kelas')->group(function () {


    // output tampilan
    Route::get('tampilan', function () {
        return view('tampilan');
    })->name('halaman-tampilan');

    Route::prefix('network')->group(function () {
        // Route yang ada pada prefix kelas
        Route::get('mtcna', function () {
            return "Ini adalah kelas mtcna ";
        });
    });

    Route::get('laravel', function () {
        return "Ini adalah kelas laravel ";
    });

    Route::get('iot', function () {
        return "Ini adalah kelas iot ";
    });
});

// cara memanggil route yang perintahnya terdapat pada controller
Route::get('say-hello', [BarangController::class, 'hello'])
->name('respon-hello');





