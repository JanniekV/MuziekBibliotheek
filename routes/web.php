<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\SongController;

Route::redirect('/', '/home');

Route::get('/home', [HomeController::class, 'show'])->name('home');

Route::get('/library', [LibraryController::class, 'show'])->name('library');

Route::get('/songs', [SongController::class, 'show'])->name('songs');

// Toont de pagina met het formulier
Route::get('/songs/create', [SongController::class, 'create'])->name('songs.create');

// Ontvangt het verstuurde formulier
Route::post('/songs', [SongController::class, 'store'])->name('songs.store');

Route::get('/song/delete/{id}', [SongController::class, 'delete'])->name('DeleteSong');

Route::get('/song/update/{id}', [SongController::class, 'showUpdateForm'])->name('UpdateSongForm');

Route::post('/song/update', [SongController::class, 'update'])->name('UpdateSong');