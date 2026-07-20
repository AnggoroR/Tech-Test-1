<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Bagian Landing page
Route::get('/', function () {
    return view('home', ['title' => 'Landing Page']);
});

// Bagian Login
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login')->middleware('guest');
    Route::post('/login', 'authenticate');
    Route::post('/logout', 'logout');
});

// Bagian Register
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'index')->name('register')->middleware('guest');
    Route::post('/register', 'store');
});

// Bagian Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Bagian Product Dashboard
Route::middleware('auth')->controller(ProductController::class)->group(function () {
    Route::get('/dashboard/products', 'index')->name('index-product');
    Route::get('/dashboard/products/create', 'create')->name('create-product');
    Route::post('/dashboard/products/store', 'store')->name('store-product');
    Route::get('/dashboard/products/show/{id}', 'show')->name('show-product');
    Route::get('/dashboard/products/edit/{id}', 'edit')->name('edit-product');
    Route::post('/dashboard/products/update/{id}', 'update')->name('update-product');
    Route::delete('/dashboard/products/delete/{id}', 'destroy')->name('delete-product');
});

// Bagian Transaction Dashboard
Route::middleware('auth')->controller(TransactionController::class)->group(function () {
    Route::get('/dashboard/transactions', 'index')->name('index-transaction');
    Route::get('/dashboard/transactions/create', 'create')->name('create-transaction');
    Route::post('/dashboard/transactions/store', 'store')->name('store-transaction');
    Route::get('/dashboard/transactions/show/{id}', 'show')->name('show-transaction');
    Route::get('/dashboard/transactions/edit/{id}', 'edit')->name('edit-transaction');
    Route::post('/dashboard/transactions/update/{id}', 'update')->name('update-transaction');
    Route::delete('/dashboard/transactions/delete/{id}', 'destroy')->name('delete-transaction');
});

