<?php

use App\Http\Controllers\CakeController;
use App\Http\Controllers\Admin\CakeController as AdminCakeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CakeController::class, 'index']);
Route::get('/cakes/{cake}', [CakeController::class, 'show']);

// Admin

Route::prefix('admin')->name('admin.')->group(function (){
    Route::resource('cakes', AdminCakeController::class)->except(['show']);
    Route::patch('cakes/{cake}/toggle-availability', [AdminCakeController::class, 'toggleAvailability'])
        ->name('cakes.toggle-availability');
});