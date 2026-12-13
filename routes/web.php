<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('clientes.index'));

Route::resource('clientes', ClienteController::class)->except('show');
Route::resource('pagos', PagoController::class)->except('show');