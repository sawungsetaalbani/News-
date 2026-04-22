<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryService;
use App\Http\Controllers\Api\NewsApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| CATEGORY API
|--------------------------------------------------------------------------
*/

Route::get('/categories', [CategoryService::class,'get']);

Route::get('/categories/{id}', [CategoryService::class,'detail']);

Route::post('/categories', [CategoryService::class,'store']);

Route::put('/categories/{id}', [CategoryService::class,'update']);

Route::delete('/categories/{id}', [CategoryService::class,'destroy']);


Route::prefix('news')->group(function () {

    Route::get('/',          [NewsApiController::class, 'index']);
    Route::get('/{id}',      [NewsApiController::class, 'show']);
    Route::post('/',         [NewsApiController::class, 'store']);
    Route::post('/{id}',     [NewsApiController::class, 'update']); // POST karena multipart
    Route::delete('/{id}',   [NewsApiController::class, 'destroy']);

});