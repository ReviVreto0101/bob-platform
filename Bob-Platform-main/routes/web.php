<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Site\BusinessApplicationController;
use App\Http\Controllers\Site\LanguageController;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Site\SingleBeachBarController;
use App\Http\Controllers\Site\DoSpacesController;
use App\Http\Controllers\Site\ReservationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [SiteController::class, 'index'])->name('home');


Route::controller(SiteController::class)->name('sites.')->group(function () {
    Route::get('about-us', 'aboutUs')->name('about');
    Route::get('beaches', 'beachBars')->name('beach');
    Route::get('business', 'business')->name('business');
    Route::get('business/application', 'businessApplicationForm')->name('business.application');
    Route::get('search-list', 'searchListView')->name('search.list');
    Route::get('/location/{location}','beachesByLocation')->name('location');

    Route::get('filter-businesses', 'filterBeaches')->name('filter.beaches');
    Route::get('filter-services', 'filterByServices')->name('filter.services');
    Route::get('/images/{folder}/{filename?}', 'showImage')->name('images.show');
    Route::get('/beach/{id}', 'showBeachBar')->name('beachBar.show');
    Route::get('/map-search', 'mapSearch')->name('map.search');
  
    Route::post('/favorite/add','addFavorites')->name('favorite.add');
    Route::post('/favorite/remove',  'removeFavorites')->name('favorite.remove');

    // In web.php or your routes file



});

Route::controller(SingleBeachBarController::class)->name('sites.')->group(function () {
    Route::get('single-beach/{id}', 'show')->name('beach.single');
    Route::post('/filter-rezervations', 'searchByDate')->name('search.by.date');
});

Route::get('/file/{filename}', [DoSpacesController::class, 'serveFile'])->name('do.file');


Route::controller(BusinessApplicationController::class)->name('sites.')->group(function () {
    Route::post('add/business/aplication', 'storeApplication')->name('add.business.application');
    Route::post('add/business/aplication/phone', 'storePhoneApplication')->name('add.business.application.phone');
});

Route::controller(LanguageController::class)->name('sites.')->group(function () {

    Route::post('/language-change', 'changeLanguage')->name('language.change');
});

Route::post('/reserve-umbrella', [ReservationController::class, 'reserveUmbrella'])->name('reserve.umbrella');
Route::get('/cart', [ReservationController::class, 'cart'])->name('cart')->middleware('auth');
Route::post('/remove-reservation', [ReservationController::class, 'removeReservation'])->name('remove-reservation');
Route::post('/store-reservations', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/reservation-saved', [ReservationController::class, 'success'])->name('reservation.saved');
