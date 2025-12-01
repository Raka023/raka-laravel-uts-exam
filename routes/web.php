<?php

use App\Http\Controllers\GoodsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GoodsController::class, 'index']);

Route::get('/goods/create', [GoodsController::class, 'create']);
Route::post('/goods', [GoodsController::class, 'store']);

Route::get('/goods/{goods}/edit', [GoodsController::class, 'edit']);
Route::patch('/goods/{goods}', [GoodsController::class, 'update']);

Route::delete('/goods/{goods}', [GoodsController::class, 'destroy']);
