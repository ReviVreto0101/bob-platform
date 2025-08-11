<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
|
*/

Route::group(['middleware' => ['web','auth']], function () {
    Route::name('user.')->group(function () {
        Route::get('/profile', [UserController::class, 'index'])->name('profile');
        Route::post('/update', [UserController::class, 'update'])->name('update');
        Route::get('/te-preferuarat', [UserController::class, 'favorites'])->name('favorites');
        Route::get('/favorites', [UserController::class, 'favoritesData'])->name('favorites.data');
        Route::get('/faqs', [UserController::class, 'faq'])->name('faq');
        Route::get('/rezervimet', [UserController::class, 'myreservation'])->name('myreservation');
        Route::get('/vleresimet', [UserController::class, 'myevaluation'])->name('myevaluation');
    });
});