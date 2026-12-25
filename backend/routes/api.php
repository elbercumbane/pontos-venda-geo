<?php

use App\Http\Controllers\Api\PontoVendaController;
use Illuminate\Support\Facades\Route;

Route::get('pontos/proximos', [PontoVendaController::class, 'proximos']);
Route::post('pontos/importar', [PontoVendaController::class, 'importar']);
Route::get('cobertura', [PontoVendaController::class, 'cobertura']);

Route::apiResource('pontos', PontoVendaController::class)
    ->parameters(['pontos' => 'ponto']);
