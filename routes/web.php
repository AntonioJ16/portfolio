<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/contacto', [ContactController::class, 'store'])->name('contacto.store');
Route::view('/privacidad', 'privacidad')->name('privacidad');
