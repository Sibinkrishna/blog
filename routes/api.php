<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;


Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{slug}', [PostController::class, 'show']);
Route::post('/posts', [PostController::class, 'store']);
Route::post('/posts/{slug}', [PostController::class, 'update']);
Route::delete('/posts/{slug}', [PostController::class, 'destroy']);