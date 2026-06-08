<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

# START PTM 11
Route::group([
    'as' => 'api.'
], function() {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::group([
        'middleware' => ['auth:sanctum'],
    ], function () {
        Route::apiResource('user', UserController::class);
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
# END PTM 11
