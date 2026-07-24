<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TruckerController;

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
})->name('welcome');
//Usuarios
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/{id}',[UserController::class, 'show'])->name('users.show');
Route::get('/users/{usuarios}/editar',[UserController::class,'edit'])->name('users.edit');
Route::put('/users/{usuarios}',[UserController::class,'edit'])->name('users.update');
Route::delete('/users/{usuarios}',[UserController::class,'destroy'])->name('users.destroy');
//Camiones
Route::get('/trucks/create', [TruckController::class, 'create'])->name('trucks.create');
Route::post('/trucks', [TruckController::class, 'store'])->name('trucks.store');
Route::get('/trucks', [TruckController::class, 'index'])->name('trucks.index');
Route::get('/trucks/{id}',[TruckController::class, 'show'])->name('trucks.show');
Route::get('/trucks/{camiones}/editar',[TruckController::class,'edit'])->name('trucks.edit');
Route::put('/trucks/{camiones}',[TruckController::class,'edit'])->name('trucks.update');
Route::delete('/trucks/{camiones}',[TruckController::class,'destroy'])->name('trucks.destroy');
//Provincias
Route::get('/provinces/create', [ProvinceController::class, 'create'])->name('provinces.create');
Route::post('/provinces', [ProvinceController::class, 'store'])->name('provinces.store');
Route::get('/provinces', [ProvinceController::class, 'index'])->name('provinces.index');
Route::get('/provinces/{id}',[ProvinceController::class, 'show'])->name('provinces.show');
Route::get('/provinces/{provincias}/editar',[ProvinceController::class,'edit'])->name('provinces.edit');
Route::put('/provinces/{provincias}',[ProvinceController::class,'edit'])->name('provinces.update');
Route::delete('/provinces/{provincias}',[ProvinceController::class,'destroy'])->name('provinces.destroy');
//Camioneros
Route::get('/truckers/create', [TruckerController::class, 'create'])->name('truckers.create');
Route::post('/truckers', [TruckerController::class, 'store'])->name('truckers.store');
Route::get('/truckers', [TruckerController::class, 'index'])->name('truckers.index');
Route::get('/truckers/{id}',[TruckerController::class, 'show'])->name('truckers.show');
Route::get('/truckers/{camioneros}/editar',[TruckerController::class,'edit'])->name('truckers.edit');
Route::put('/truckers/{camioneros}',[TruckerController::class,'edit'])->name('truckers.update');
Route::delete('/truckers/{camioneros}',[TruckerController::class,'destroy'])->name('truckers.destroy');
//Paquetes
Route::get('/paquetes/create', [PackageController::class, 'create'])->name('paquetes.create');
Route::post('/paquetes', [PackageController::class, 'store'])->name('paquetes.store');
Route::get('/paquetes', [PackageController::class, 'index'])->name('paquetes.index');
Route::get('/paquetes/{id}',[PackageController::class, 'show'])->name('paquetes.show');
Route::get('/paquetes/{paquetes}/editar',[PackageController::class,'edit'])->name('paquetes.edit');
Route::put('/paquetes/{paquetes}',[PackageController::class,'edit'])->name('paquetes.update');
Route::delete('/paquetes/{paquetes}',[PackageController::class,'destroy'])->name('paquetes.destroy');