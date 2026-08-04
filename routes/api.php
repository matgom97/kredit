<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas para el controlador CreditoController
Route::get('/creditos', [App\Http\Controllers\CreditoController::class, 'index']);
Route::post('/creditos', [App\Http\Controllers\CreditoController::class, 'store']);
Route::put('/creditos/update', [App\Http\Controllers\CreditoController::class, 'update']);
Route::get('/creditos/show', [App\Http\Controllers\CreditoController::  class, 'show']);
Route::delete('/creditos/destroy', [App\Http\Controllers\CreditoController::class, 'destroy']);