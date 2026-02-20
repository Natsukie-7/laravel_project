<?php

use App\Http\Controllers\Lista1Controllers\Exercicio1Controller;
use App\Http\Controllers\Lista1Controllers\Exercicio2Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('lista1')->group(function () {
    Route::prefix('/exercicio1')->group(function () {
        Route::get('/', [Exercicio1Controller::class, 'render']);
        Route::post('/', [Exercicio1Controller::class, 'submit']);
    });
    
    Route::prefix('/exercicio2')->group(function () {
        Route::get('/', [Exercicio2Controller::class, 'render']);
        Route::post('/', [Exercicio2Controller::class, 'submit']);
    });
});