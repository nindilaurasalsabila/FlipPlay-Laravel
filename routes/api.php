<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\CreatorController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{id}', [MediaController::class, 'show']);
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/media', [MediaController::class, 'store']);
    Route::put('/media/{id}', [MediaController::class, 'update']);
    Route::patch('/media/{id}', [MediaController::class, 'update']);
    Route::delete('/media/{id}', [MediaController::class, 'destroy']);
    Route::get('/users/{user}/collection', [CollectionController::class, 'index']);
    Route::post('/users/{user}/collection/{medium}', [CollectionController::class, 'store']);
    Route::delete('/users/{user}/collection/{medium}', [CollectionController::class, 'destroy']);


    Route::middleware('role:creator')
        ->prefix('creator')
        ->group(function () {

            Route::get('/media', [CreatorController::class, 'index']);
            Route::post('/media', [CreatorController::class, 'store']);
            Route::put('/media/{id}', [CreatorController::class, 'update']);
            Route::patch('/media/{id}', [CreatorController::class, 'update']);
            Route::delete('/media/{id}', [CreatorController::class, 'destroy']);
        });

});
