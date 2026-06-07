<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts',                 [PostApiController::class, 'index']);
Route::get('/posts/{id}',            [PostApiController::class, 'show']);
Route::post('/posts',                [PostApiController::class, 'store']);
Route::put('/posts/{id}',            [PostApiController::class, 'update']);
Route::delete('/posts/{id}',         [PostApiController::class, 'destroy']);
Route::post('/posts/{id}/favourite', [PostApiController::class, 'saveFavourite']);
Route::delete('/favourites/{id}',    [PostApiController::class, 'removeFavourite']);