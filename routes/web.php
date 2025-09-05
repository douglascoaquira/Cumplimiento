<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CumplimientoController;

/*Route::get('/', function () {
    return view('welcome');
});*/
Route::get('/', function () { return redirect('/cumplimiento/create'); });

Route::get('/cumplimiento/create', [CumplimientoController::class, 'create'])->name('cumplimiento.create');
Route::post('/cumplimiento', [CumplimientoController::class, 'store'])->name('cumplimiento.store');

Route::get('/cumplimiento/create2', [CumplimientoController::class, 'create2'])->name('cumplimiento.create2'); // Segundo formulario
Route::post('/cumplimiento2', [CumplimientoController::class, 'store2'])->name('cumplimiento.store2');

Route::get('/cumplimiento/create3', [CumplimientoController::class, 'create3'])->name('cumplimiento.create3'); // tercer formulario
Route::post('/cumplimiento3', [CumplimientoController::class, 'store3'])->name('cumplimiento.store3');

Route::get('/cumplimiento', [CumplimientoController::class, 'index'])->name('cumplimiento.index'); // opcional





