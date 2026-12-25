<?php

use App\Http\Controllers\Api\PontoVendaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('pontos/proximos', [PontoVendaController::class, 'proximos']);
Route::post('pontos/importar', [PontoVendaController::class, 'importar']);

Route::apiResource('pontos', PontoVendaController::class)
    ->parameters(['pontos' => 'ponto']);
