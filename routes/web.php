<?php

use App\Http\Controllers\CakeController;
use App\Http\Controllers\Admin\CakeController as AdminCakeController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CakeController::class, 'index']);
Route::get('/cakes/{cake}', [CakeController::class, 'show']);

// Admin

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (){
    Route::resource('cakes', AdminCakeController::class)->except(['show']);
    Route::patch('cakes/{cake}/toggle-availability', [AdminCakeController::class, 'toggleAvailability'])
        ->name('cakes.toggle-availability');
});

//Login

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

//Logout
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

