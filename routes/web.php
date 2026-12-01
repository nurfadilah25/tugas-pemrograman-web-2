<?php

use App\Http\Controllers\JamController;
use App\Http\Controllers\StrapController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/jam', [JamController::class, 'index'])->name('jam.index');
Route::get('/jam/create', [JamController::class, 'create'])->name('jam.create');
Route::post('/jam', [JamController::class, 'store'])->name('jam.store');
Route::get('/jam/{jam}/edit', [JamController::class, 'edit'])->name('jam.edit');
Route::put('/jam/{jam}', [JamController::class, 'update'])->name('jam.update');
Route::delete('/jam/{jam}', [JamController::class, 'destroy'])->name('jam.destroy');
Route::get('/jam/{jam}', [JamController::class, 'show'])->name('jam.show');

Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create');
Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');

Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');

Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])->name('supplier.show');

Route::get('/strap', [StrapController::class, 'index'])->name('strap.index');
Route::get('/strap/create', [StrapController::class, 'create'])->name('strap.create');
Route::post('/strap', [StrapController::class, 'store'])->name('strap.store');
Route::get('/strap/{strap}/edit', [StrapController::class, 'edit'])->name('strap.edit');
Route::get('/strap/{strap}', [StrapController::class, 'show'])->name('strap.show');
Route::put('/strap/{strap}', [StrapController::class, 'update'])->name('strap.update');

Route::put('/strap/{strap}', [StrapController::class, 'update'])->name('strap.update');
Route::delete('/strap/{strap}', [StrapController::class, 'destroy'])->name('strap.destroy');

Route::get('/', function () {
    return to_route('jam.index');
});
