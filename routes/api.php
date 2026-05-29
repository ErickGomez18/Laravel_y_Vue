<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('/cruds', 'App\Http\Controllers\CrudsController', [
    'except' => ['edit', 'show', 'store']
]);