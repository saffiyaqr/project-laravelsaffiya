<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\kelasController;
use App\Http\Controllers\SiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//kelas
Route::get('/kelas', [kelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/create', [kelasController::class, 'create'])->name('kelas.create');
Route::post('/kelas/store', [kelasController::class, 'store'])->name('kelas.store'); 
Route::get('/kelas/{id}/edit', [kelasController::class, 'edit'])->name('kelas.edit');
Route::put('/kelas/{id}', [kelasController::class, 'update'])->name('kelas.update');
Route::get('/kelas/{id}', [kelasController::class, 'destroy'])->name('kelas.destroy');

//siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store'); 
Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
Route::get('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
