<?php

use App\Http\Controllers\ActionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/tevekenysegek',[ActionController::class, 'index']);

Route::post('/tevekenyseg',[ActionController::class, 'store']);

Route::delete('/tevekenyseg/{id}',[ActionController::class, 'destroy']);

Route::put('/tevekenyseg/{id}',[ActionController::class, 'update']);
