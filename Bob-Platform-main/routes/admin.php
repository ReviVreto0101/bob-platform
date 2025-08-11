<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BeachController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LanguageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UmbrellaTypeController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ManageBusinessApplicationController;
use App\Http\Controllers\Admin\ManageBusinessController;
use App\Http\Controllers\Admin\ManageRoleController;
use App\Http\Controllers\Admin\ManageUsersController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ReservationController;

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
|
*/

Route::group(['middleware' => ['web', 'auth', 'restrict:admin']], function () {

  Route::controller(AdminController::class)->name('dashboard.')->prefix('dashboard')->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/profile', 'profile')->name('profile');
    Route::post('/profile/update/{id}', 'updateProfile')->name('update');
    Route::post('/change/password','changePassword')->name('password');
  });


  Route::controller(ManageUsersController::class)->name('users.')->prefix('manage/users')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/store', 'store')->name('store');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/delete/{id}', 'remove')->name('remove');
  });

  Route::controller(ManageRoleController::class)->name('roles.')->prefix('manage/roles')->group(function () {
    Route::get('/', 'roles')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/remove/{id}', 'remove')->name('remove');
  });

  Route::controller(UmbrellaTypeController::class)->name('umbrellas.')->prefix('manage/umbrellas')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/show', 'show')->name('show');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update', 'update')->name('update');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
  });

  Route::controller(ServiceController::class)->name('services.')->prefix('manage/services')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/show', 'show')->name('show');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update', 'update')->name('update');
    Route::post('/destroy/{id}', 'destroy')->name('destroy');
    Route::post('/add/group', 'addGroup')->name('addGroup');
    Route::post('/update/group/{id}', 'updateGroup')->name('updateGroup');
    Route::post('/destroy/group/{id}', 'destroyGroup')->name('destroyGroup');
  });

  Route::controller(BeachController::class)->name('beaches.')->prefix('manage/beaches')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/edit/{id}', 'edit')->name('edit');

    Route::post('/udpate/{id}', 'update')->name('update');
    Route::post('/destroy/{id}', 'destroy')->name('destroy');
  });

  Route::controller(ReservationController::class)->name('reservations.')->prefix('manage/reservations')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/view/{id}', 'view')->name('view');
  
  });
  Route::controller(InvoiceController::class)->name('invoices.')->prefix('manage/invoices')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/invoice/{id}', 'generateInvoice')->name('invoice');
    Route::get('/invoice/details/{id}', 'show')->name('show');
   
  
  });

  




  Route::controller(ManageBusinessApplicationController::class)->name('applications.')->prefix('manage/applications')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/show', 'show')->name('show');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/remove/{id}', 'remove')->name('remove');
  });

  Route::controller(ManageBusinessController::class)->name('businesses.')->prefix('manage/business')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/show', 'show')->name('show');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/destroy/{id}', 'destroy')->name('destroy');
  });

  Route::controller(LanguageController::class)->name('languages.')->prefix('manage/language')->group(function () {
    Route::get('/', 'langManage')->name('all');
    Route::post('/store', 'langStore')->name('store');
    Route::post('language/delete/{id}', 'langDelete')->name('remove');
    Route::post('language/update/{id}', 'langUpdate')->name('update');
    Route::get('language/edit/{id}', 'langEdit')->name('key');
    Route::post('language/import', 'langImport')->name('import');
    Route::post('language/store/key/{id}', 'storeLanguageJson')->name('store.key');
    Route::post('language/delete/key/{id}', 'deleteLanguageJson')->name('delete.key');
    Route::post('language/update/key/{id}', 'updateLanguageJson')->name('update.key');
    Route::get('exports/keyword{id}', 'exportKeywords')->name('export.keywords');
  });

  Route::controller(NotificationController::class)->name('notifications.')->prefix('manage/notification')->group(function () {
    Route::get('/read/notification/{id}', 'notificationRead')->name('read');
    Route::get('/read/all/notifications', 'readAllNotifications')->name('read.all');
  });

  Route::controller(FaqController::class)->name('faqs.')->prefix('manage/faqs')->group(function () {
    Route::get('/', 'index')->name('all');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/destroy/{id}', 'destroy')->name('destroy');
    Route::post('/create', 'create')->name('create');
  });
});
