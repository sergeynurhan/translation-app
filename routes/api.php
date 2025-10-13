<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TranslateCrudController;
use App\Http\Controllers\Api\V1\TranslateInfoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::prefix('v1/translate')->group(static function (): void {
//     Route::controller(TranslateInfoController::class)
//         ->middleware(['auth:sanctum'])
//         ->group(static function (): void {
//             Route::get('/', 'translate');
//         });

//     Route::controller(TranslateCrudController::class)
//         ->middleware(['auth:sanctum'])
//         ->group(static function (): void {
//             Route::put('/{translation}', 'update');
//         });
// });

// require __DIR__ . '/auth.php';
