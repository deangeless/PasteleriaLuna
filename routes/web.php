<?php

use App\Http\Controllers\CakeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CakeController::class, 'index']);
Route::get('/cakes/{cake}', [CakeController::class, 'show']);