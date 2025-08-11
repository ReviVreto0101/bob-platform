<?php

use App\Http\Controllers\Business\BusinessController;
use App\Http\Controllers\Business\BusinessDashboardController;
use App\Http\Controllers\Business\BusinessProfileController;
use App\Http\Controllers\Business\ManageBeachController;
use App\Http\Controllers\Business\ProfileController;
use App\Http\Controllers\Business\StaffController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
|
*/

Route::group(['middleware' => ['web', 'auth','restrict:business']], function () {

    Route::get('/home', [BusinessDashboardController::class, 'index'])->name('home');
    Route::get('/reservations', [BusinessDashboardController::class, 'reservations'])->name('reservations');
    Route::get('/reservations/view-all', [BusinessDashboardController::class, 'reservationsAll'])->name('reservations.reservationsAll');
    Route::post('/update-reservation-status/{id}', [BusinessDashboardController::class, 'updateStatus']);
    Route::get('/download/invoice/{id}', [BusinessDashboardController::class, 'generateInvoice'])->name('invoice');

    Route::get('/cashbox', [BusinessDashboardController::class, 'cashbox'])->name('cashbox');
    Route::get('/statistics', [BusinessDashboardController::class, 'statistics'])->name('statistics');
    Route::get('/staff', [BusinessDashboardController::class, 'staff'])->name('staff');
    Route::get('/business', [BusinessDashboardController::class, 'business'])->name('business');
    

    Route::get('beach-bar', [BusinessProfileController::class, 'beachBar'])->name('beachBar');
    Route::post('beach-bar', [BusinessProfileController::class, 'saveBeachBar'])->name('saveBeachBar');

    Route::prefix('beaches')->name('beaches.')->group(function () {
        Route::get('create', [ManageBeachController::class, 'create'])->name('create');
        Route::post('save-form', [ManageBeachController::class, 'handleStep'])->name('handleStep');
        Route::get('edit/{id}', [ManageBeachController::class, 'edit'])->name('edit');
        Route::get('edit-details/{id}', [ManageBeachController::class, 'editDetails'])->name('editDetails');
        Route::post('update-details/{id}', [ManageBeachController::class, 'updateDetails'])->name('updateDetails');
        Route::post('update', [ManageBeachController::class, 'update'])->name('update');
        Route::post('/beaches/{beach}/images/{image}', [ManageBeachController::class, 'deleteImage'])->name('deleteImage');

        // Route::post('delete-image', [ManageBeachController::class, 'deleteImage'])->name('deleteImage');
    });


    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('add', [StaffController::class, 'addUser'])->name('add');
        Route::post('create', [StaffController::class, 'store'])->name('create');
        Route::get('edit/{userId}', [StaffController::class, 'edit'])->name('edit');
        Route::post('update/{userId}', [StaffController::class, 'update'])->name('update');
        Route::post('remove/{userId}', [StaffController::class, 'remove'])->name('remove');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/profile', [ProfileController::class, 'index'])->name('index');
        Route::post('/update/{id}', [ProfileController::class, 'update'])->name('update');

        Route::get('/change/password', [ProfileController::class, 'password'])->name('password');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
       
    });

    Route::prefix('business')->name('business.')->group(function () {
        Route::post('/update', [BusinessController::class, 'update'])->name('update');
       
       
    });
});
