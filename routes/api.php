<?php

use App\Http\Controllers\Api\V1\LoginController;
use App\Http\Controllers\Api\V1\UmkmController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::prefix('/v1')->group(function () {
	Route::post('login', LoginController::class);

    Route::middleware([
        'jwt.auth',
    ])->group(function () {
        Route::resource('umkm', UmkmController::class, [
            'only' => ['index', 'store', 'show', 'update', 'destroy']
        ]);
    });
});
