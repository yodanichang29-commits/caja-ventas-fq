<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ProductoController;

Route::get('/', [VentaController::class, 'crear'])->name('caja');

Route::post('/ventas', [VentaController::class, 'guardar'])
    ->name('ventas.guardar');

Route::get('/ticket/{venta}', [VentaController::class, 'ticket'])
    ->name('ventas.ticket');

// 🔹 Rutas de productos
Route::get('/productos', [ProductoController::class, 'index'])
    ->name('productos.index');

Route::post('/productos', [ProductoController::class, 'store'])
    ->name('productos.store');

Route::post('/productos/{producto}', [ProductoController::class, 'update'])
    ->name('productos.update');



    Route::get('/ventas/historial', [VentaController::class, 'historial'])
    ->name('ventas.historial');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
    ->name('productos.destroy');


    Route::get('/ventas/{venta}/detalle', [VentaController::class, 'detalle'])
    ->name('ventas.detalle');

Route::post('/productos/{producto}/toggle-estado', [ProductoController::class, 'toggleEstado'])
    ->name('productos.toggle-estado');

    // Ventas en espera
Route::post('/caja/espera/guardar', [VentaController::class, 'guardarEnEspera'])->name('caja.espera.guardar');
Route::post('/caja/espera/recuperar/{index}', [VentaController::class, 'recuperarEspera'])->name('caja.espera.recuperar');
Route::delete('/caja/espera/eliminar/{index}', [VentaController::class, 'eliminarEspera'])->name('caja.espera.eliminar');