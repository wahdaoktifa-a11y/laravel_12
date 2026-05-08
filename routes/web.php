<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AnggotaController;

Route::get('/', function () {
    return redirect('/login/admin');
});

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get(
    '/login/admin',
    [LoginController::class, 'loginAdmin']
);

Route::post(
    '/login/admin',
    [LoginController::class, 'prosesLoginAdmin']
);

Route::get(
    '/logout/admin',
    [LoginController::class, 'logoutAdmin']
);

/*
|--------------------------------------------------------------------------
| LOGIN MAHASISWA
|--------------------------------------------------------------------------
*/

Route::get(
    '/login/mahasiswa',
    [LoginController::class, 'loginMahasiswa']
);

Route::post(
    '/login/mahasiswa',
    [LoginController::class, 'prosesLoginMahasiswa']
);

Route::get(
    '/dashboard/mahasiswa',
    [LoginController::class, 'dashboardMahasiswa']
);

Route::get(
    '/logout/mahasiswa',
    [LoginController::class, 'logoutMahasiswa']
);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['admin'])->group(function () {

    Route::get(
        '/dashboard/admin',
        [AnggotaController::class, 'index']
    );

    Route::get(
        '/anggota/tambah',
        [AnggotaController::class, 'create']
    );

    Route::post(
        '/anggota/tambah',
        [AnggotaController::class, 'store']
    );

    Route::get(
        '/anggota/detail/{id}',
        [AnggotaController::class, 'show']
    );

    Route::get(
        '/anggota/edit/{id}',
        [AnggotaController::class, 'edit']
    );

    Route::post(
        '/anggota/update/{id}',
        [AnggotaController::class, 'update']
    );

    Route::get(
        '/anggota/hapus/{id}',
        [AnggotaController::class, 'destroy']
    );
});