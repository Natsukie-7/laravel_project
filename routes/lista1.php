<?php

use App\Http\Controllers\Lista1Controllers\Exercicio1Controller;
use App\Http\Controllers\Lista1Controllers\Exercicio2Controller;
use App\Http\Controllers\Lista1Controllers\Exercicio3Controller;
use App\Http\Controllers\Lista1Controllers\Exercicio4Controller;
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
    
    Route::prefix('/exercicio3')->group(function () {
        Route::get('/', [Exercicio3Controller::class, 'render']);
        Route::post('/', [Exercicio3Controller::class, 'submit']);
    });
    
    Route::prefix('/exercicio4')->group(function () {
        Route::get('/', [Exercicio4Controller::class, 'render']);
        Route::post('/', [Exercicio4Controller::class, 'submit']);
    });
});