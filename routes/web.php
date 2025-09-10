<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HarvestController;

// Route::get('/', function () {
//     return view('landing');
// });
Route::get('/', [HarvestController::class, 'index']);
// Main
Route::get('/login', [AdminController::class, 'login'])->name('login');
Route::post('/login', [AdminController::class, 'loginPost'])->name('login');
Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
Route::get('/kategori', [HarvestController::class, 'category']);
Route::get('/buah-buahan', [HarvestController::class, 'fruit']);
Route::get('/sayuran', [HarvestController::class, 'vegetable']);
Route::get('/wilayah', [HarvestController::class, 'place']);
Route::get('/kontak', [HarvestController::class, 'contact']);

// Buah - Buahan
Route::get('/buah-buahan/strawberry', [HarvestController::class, 'strawberry']);
Route::get('/buah-buahan/kopi', [HarvestController::class, 'coffee']);
Route::get('/buah-buahan/{id}', [HarvestController::class, 'viewfruit']);

// Sayuran
Route::get('/sayuran/bawang-putih', [HarvestController::class, 'bawangputih']);
Route::get('/sayuran/bawang-merah', [HarvestController::class, 'bawangmerah']);
Route::get('/sayuran/daun-bawang', [HarvestController::class, 'daunbawang']);
Route::get('/sayuran/sawi-hijau', [HarvestController::class, 'sawihijau']);
Route::get('/sayuran/kol', [HarvestController::class, 'kol']);
Route::get('/sayuran/wortel', [HarvestController::class, 'wortel']);
Route::get('/sayuran/buncis', [HarvestController::class, 'buncis']);
Route::get('/sayuran/kacang-koro', [HarvestController::class, 'kacangkoro']);
Route::get('/sayuran/{id}', [HarvestController::class, 'viewvegetable']);

Route::group(['middleware' => 'nologin'], function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);

    Route::get('/admin/kelompok-tani', [AdminController::class, 'group'])->name('group');
    Route::get('/admin/kelompok-tani/tambah', [AdminController::class, 'groupadd'])->name('groupadd');
    Route::post('/admin/kelompok-tani/tambah', [AdminController::class, 'groupaddPost'])->name('groupadd');
    Route::get('/admin/kelompok-tani/{id}/edit', [AdminController::class, 'groupedit'])->name('groupedit');
    Route::put('/admin/kelompok-tani/{id}/edit', [AdminController::class, 'groupeditPost'])->name('groupedit');
    Route::get('/admin/kelompok-tani/{id}/hapus', [AdminController::class, 'groupdelete'])->name('groupdelete');

    Route::get('/admin/buah-buahan', [AdminController::class, 'fruit'])->name('fruit');
    Route::get('/admin/buah-buahan/tambah', [AdminController::class, 'fruitadd'])->name('fruitadd');
    Route::post('/admin/buah-buahan/tambah', [AdminController::class, 'fruitaddPost'])->name('fruitadd');
    Route::get('/admin/buah-buahan/{id}/edit', [AdminController::class, 'fruitedit'])->name('fruitedit');
    Route::put('/admin/buah-buahan/{id}/edit', [AdminController::class, 'fruiteditPost'])->name('fruitedit');
    Route::get('/admin/buah-buahan/{id}/hapus', [AdminController::class, 'fruitdelete'])->name('fruitdelete');

    Route::get('/admin/sayuran', [AdminController::class, 'vegetable'])->name('vegetable');
    Route::get('/admin/sayuran/tambah', [AdminController::class, 'vegetableadd'])->name('vegetableadd');
    Route::post('/admin/sayuran/tambah', [AdminController::class, 'vegetableaddPost'])->name('vegetableadd');
    Route::get('/admin/sayuran/{id}/edit', [AdminController::class, 'vegetableedit'])->name('vegetableedit');
    Route::put('/admin/sayuran/{id}/edit', [AdminController::class, 'vegetableeditPost'])->name('vegetableedit');
    Route::get('/admin/sayuran/{id}/hapus', [AdminController::class, 'vegetabledelete'])->name('vegetabledelete');
});
// Admin
