<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ContactController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

// route contact
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.show');
Route::post('/contact/invia', [ContactController::class, 'submitForm'])->name('contact.submit');

// route service
Route::get('/service/{slug}', [PublicController::class, 'serviceDetail'])->name('service.detail');