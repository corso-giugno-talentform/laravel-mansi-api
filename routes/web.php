<?php

use App\Http\Controllers\AnimeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnimeController::class, 'index'])->name('anime.index');
Route::get('/genere/dettaglio/{id}', [AnimeController::class, 'detail'])->name('anime.detail');
Route::get('/genere/{id}', [AnimeController::class, 'genre'])->name('anime.genre');
