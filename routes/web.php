<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/translation', function () {
    return Inertia::render('TranslationApp');
})->name('translation');

Route::get('/history', function () {
    return Inertia::render('TranslationHistory');
})->name('history');

Route::get('/frontend-test', function () {
    return Inertia::render('FrontendTest');
})->name('frontend.test');
