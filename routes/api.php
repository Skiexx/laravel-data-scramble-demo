<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Users CRUD
Route::get('users', [UserController::class, 'index']);
Route::get('users/{user}', [UserController::class, 'show']);
Route::post('users', [UserController::class, 'store']);
Route::put('users/{user}', [UserController::class, 'update']);
Route::delete('users/{user}', [UserController::class, 'destroy']);

// User orders
Route::get('users/{user}/orders', [OrderController::class, 'index']);
Route::get('users/{user}/orders/{order}', [OrderController::class, 'show']);
Route::post('users/{user}/orders', [OrderController::class, 'store']);

// Products (с Uuid ValueObject через Cast)
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);
Route::post('products', [ProductController::class, 'store']);

// Comments (стандартный FormRequest + именованный JsonResource)
Route::get('comments', [CommentController::class, 'index']);
Route::get('comments/{comment}', [CommentController::class, 'show']);
Route::post('comments', [CommentController::class, 'store']);

// Files (stream, binary, raw responses)
Route::get('files/{filename}/download', [FileController::class, 'download']);
Route::get('export/csv', [FileController::class, 'exportCsv']);
Route::get('content/raw', [FileController::class, 'raw']);

// Articles (все трейты форматов)
Route::get('articles', [ArticleController::class, 'index']);
Route::get('articles/{article}', [ArticleController::class, 'show']);
Route::post('articles', [ArticleController::class, 'store']);
