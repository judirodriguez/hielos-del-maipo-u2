<?php

use App\Http\Controllers\Api\SolicitudPedidoController;
use Illuminate\Support\Facades\Route;

Route::prefix('solicitudes')->group(function () {
    Route::get('/', [SolicitudPedidoController::class, 'index']);
    Route::post('/', [SolicitudPedidoController::class, 'store']);
    Route::get('/{id}', [SolicitudPedidoController::class, 'show']);
    Route::put('/{id}', [SolicitudPedidoController::class, 'update']);
    Route::delete('/{id}', [SolicitudPedidoController::class, 'destroy']);
});