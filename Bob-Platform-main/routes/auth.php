<?php

use App\Http\Controllers\Auth\AuthorizationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\SocialAuthController;

Route::controller(RegisterController::class)->group(function () {

  Route::get('/register', 'showRegistrationForm')->name('register.form');
  Route::post('/register', 'register')->name('register');
  Route::get('/verify-email/{token}', [RegisterController::class, 'verifyEmail']);
});

Route::controller(LoginController::class)->group(function () {

  Route::get('/login', 'showLoginForm')->name('login.form');
  Route::post('/login', 'login')->name('login');
  Route::post('/logout', 'logout')->name('logout');
});


Route::controller(AuthorizationController::class)->group(function () {

  Route::get('/authorize', 'authorizeForm')->name('authorization');
});



Route::controller(ForgotPasswordController::class)->name('password.')->prefix('password')->group(function () {
  Route::get('reset/code', 'showCodeRequestForm')->name('code.request');
  Route::post('email', 'sendResetCode')->name('code.sent');
  Route::get('code/verify', 'showCodeForm')->name('code.form');
  Route::post('code/verify', 'verifyResetCode')->name('code.verify');
  Route::get('reset', 'showResetForm')->name('reset.form');
  Route::post('reset', 'reset')->name('reset');
  Route::get('changed', 'passwordChanged')->name('changed');
  Route::post('/temporary/{id}', 'resetTemporaryPassword')->name('reset.temporary');
  
});

Route::get('/OAuth{provider}', [SocialAuthController::class, 'redirectToProvider'])->name('socialite');
Route::get('callback/{provider}', [SocialAuthController::class, 'handleProviderCallback']);
