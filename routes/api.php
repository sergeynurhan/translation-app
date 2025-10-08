<?php

use App\Http\Controllers\Api\V1\TranslateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(TranslateController::class)
    ->prefix('v1/translate')
    ->middleware(['auth:sanctum'])
    ->group(static function (): void {
        Route::get('/', 'translate');
    });

require __DIR__ . '/auth.php';
