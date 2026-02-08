<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// роуты для аутентификации
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    // роуты интересов
    Route::get('/interests', [App\Http\Controllers\InterestController::class, 'index'])->name('interests.index');
    Route::get('/interests/list', [App\Http\Controllers\InterestController::class, 'getList'])->name('interests.list');
    Route::post('/interests', [App\Http\Controllers\InterestController::class, 'store'])->name('interests.store');
    Route::put('/interests/{interest}', [App\Http\Controllers\InterestController::class, 'update'])->name('interests.update');
    Route::delete('/interests/{interest}', [App\Http\Controllers\InterestController::class, 'destroy'])->name('interests.destroy');
    Route::get('/interests/stats', [App\Http\Controllers\InterestController::class, 'getStats'])->name('interests.stats');

    // админские роуты
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('index');
        Route::get('/user/{user}/interests', [App\Http\Controllers\AdminController::class, 'showUserInterests'])->name('user.interests');
    });
});
