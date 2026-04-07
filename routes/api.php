<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/clients', [ClientController::class, 'api_index'])->name('api.clients.index');
    Route::delete('/clients', [ClientController::class, 'api_destroy'])->name('api.clients.destroy');
});