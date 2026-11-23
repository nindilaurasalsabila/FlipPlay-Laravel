<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\CollectionController;

// Route untuk menampilkan data user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route CRUD Media
Route::apiResource('media', MediaController::class);

// Route koleksi user
Route::get('/users/{user}/collection', [CollectionController::class, 'index']);

Route::post('/users/{user}/collection/{medium}', [CollectionController::class, 'store']);

Route::delete('/users/{user}/collection/{medium}', [CollectionController::class, 'destroy']);
