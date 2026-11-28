<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AuthController;

// Autenticación
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

// Categorías
Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id');

Route::post('/categories', [CategoryController::class, 'store'])
    ->middleware(['auth:sanctum', 'role:admin']);

// Productos
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->whereNumber('id');

Route::post('/products', [ProductController::class, 'store'])
    ->middleware(['auth:sanctum', 'role:admin,seller']);

Route::put('/products/{id}', [ProductController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:sanctum', 'role:admin,seller']);

Route::patch('/products/{id}', [ProductController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:sanctum', 'role:admin,seller']);

// Pedidos
Route::get('/orders', [OrderController::class, 'index'])
    ->middleware(['auth:sanctum', 'role:admin']);

Route::get('/orders/{id}', [OrderController::class, 'show'])
    ->whereNumber('id')
    ->middleware('auth:sanctum');

Route::post('/orders', [OrderController::class, 'store'])
    ->middleware(['auth:sanctum', 'role:admin,customer']);

Route::put('/orders/{id}', [OrderController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:sanctum', 'role:admin']);

Route::patch('/orders/{id}', [OrderController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:sanctum', 'role:admin']);
