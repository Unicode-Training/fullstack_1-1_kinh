<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/products', function () {
    return view('products');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'handleLogin']);
Route::delete('/logout', [AuthController::class, 'handleLogout']);

Route::prefix('/orders')->middleware('auth')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('orders');
});

Route::get('/admin', function () {
    return view('admin');
})->middleware('auth');

Route::get('/admin/users', function () {
    return '<h1>user list</h1>';
})->middleware('auth');
