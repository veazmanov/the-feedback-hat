<?php

use App\Http\Controllers\FeedbackSessionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/privacy', 'privacy')->name('privacy');

Route::post('/s', [FeedbackSessionController::class, 'store'])
    ->middleware('throttle:10,1')->name('sessions.store');

Route::prefix('/s/{session}')->name('sessions.')->group(function () {
    Route::get('/', [FeedbackSessionController::class, 'show'])->name('show');
    Route::post('/people', [FeedbackSessionController::class, 'addPerson'])
        ->middleware('throttle:60,1')->name('people.store');
    Route::delete('/people/{participant}', [FeedbackSessionController::class, 'removePerson'])
        ->name('people.destroy');
    Route::post('/shuffle', [FeedbackSessionController::class, 'shuffle'])->name('shuffle');
});
