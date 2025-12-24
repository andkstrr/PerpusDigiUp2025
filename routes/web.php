<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'Ini halaman about';
});

Route::get('/user/{name}', function ($name) {
    return 'Halo, ' . $name;
});

Route::get('/profile', function () {
    $data = [
        'name' => 'Andika',
        'age' => 17,
    ];
    return view('profile',compact('data'));
});

Route::get('/contact',[ContactController::class,'index']);

Route::get('/', [BookController::class, 'welcome'])->name('welcome');
Route::get('/books/user/{id}', [BookController::class, 'showBook'])->name('books.showBook');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);
});