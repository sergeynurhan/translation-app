<?php

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(static function (): void {
    Route::controller(LoginController::class)
        ->group(static function (): void {
            Route::post('/login', 'store');
        });

    Route::controller(RegisterController::class)
        ->group(static function (): void {
            Route::post('/register', 'store');
        });
});
