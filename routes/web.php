<?php

use App\Http\Controllers\SpelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpelController::class, 'index'])->name('spel');
Route::post('/raad', [SpelController::class, 'raad'])->name('raad');
Route::post('/opslaan', [SpelController::class, 'opslaan'])->name('opslaan');
Route::post('/opnieuw', [SpelController::class, 'opnieuw'])->name('opnieuw');
Route::get('/beamer', [SpelController::class, 'beamer'])->name('beamer');
