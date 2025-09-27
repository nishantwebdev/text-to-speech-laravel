<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TranslationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Translation and TTS API routes
Route::prefix('translation')->group(function () {
    Route::post('/translate', [TranslationController::class, 'translate']);
    Route::post('/translate-multiple', [TranslationController::class, 'translateMultiple']);
    Route::post('/text-to-speech', [TranslationController::class, 'textToSpeech']);
    Route::post('/translate-and-speak', [TranslationController::class, 'translateAndSpeak']);
    Route::get('/languages', [TranslationController::class, 'getSupportedLanguages']);
    Route::post('/cleanup', [TranslationController::class, 'cleanup']);
    
    // History routes
    Route::get('/history', [TranslationController::class, 'getHistory']);
    Route::delete('/history', [TranslationController::class, 'clearHistory']);
});
