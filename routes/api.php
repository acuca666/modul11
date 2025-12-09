<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

route::post('/register', [App\Http\Controllers\Controller::class, 'register']);
route::post('/login', [App\Http\Controllers\Controller::class, 'login']);

route::middleware('auth:sanctum')->group(function () {

    route::post('/logout', [App\Http\Controllers\Controller::class, 'logout']);
    route::get('/me', [App\Http\Controllers\Controller::class, 'me']);


Route::get('/posts', [PostController::class, 'index']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts/{id}', [PostController::class, 'show']);
Route::put('/posts/{id}', [PostController::class, 'update']);
route::patch('/posts/{id}', [PostController::class, 'update']);
Route::delete('/posts/{id}', [PostController::class, 'destroy']);
});