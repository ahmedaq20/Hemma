<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('get-token', [\App\Http\Controllers\UserController::class, 'getToken']);
Route::post('add-person', [\App\Http\Controllers\PersonController::class, 'storeFromApi']);
