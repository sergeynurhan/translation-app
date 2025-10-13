<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Translate\TranslateController;
use App\Models\Translation;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $translation = null;

    if (request()->has('translation_id')) {
        $translation = Translation::find(request()->translation_id);
    }

    return view('dashboard', compact('translation'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::controller(TranslateController::class)
        ->prefix('translation')
        ->group(static function (): void {
            Route::post('/', 'store')->name('translate');
            Route::get('/history', 'history')->name('translation.history');
            Route::delete('/{translation}/delete', 'destroy')->name('translations.destroy');
            Route::delete('/{translation}/force-delete', 'forceDelete')->name('translation.forcedelete');

            Route::get('/{translation}/edit', 'edit')->name('translations.edit');
            Route::put('/{translation}/update', 'update')->name('translations.update');

            Route::get('/deleted', 'deletedTranslations')->name('translation.trashed');
        });
});

require __DIR__.'/auth.php';
