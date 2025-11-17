<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeController;


Route::get('/', [CoffeeController::class, 'index']);
Route::get('/coffee/{id}', [CoffeeController::class, 'detail']);
