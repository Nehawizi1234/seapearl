<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;


Route::get('/', [HomeController::class, 'home'])->name('page.main');
Route::get('/About', [AboutController::class, 'about'])->name('page.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('page.contact');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('page.gallery');
Route::get('/room_details/{slug?}', [HomeController::class, 'roomdetails'])
    ->name('page.roomdetails');
Route::get('/rooms', [HomeController::class, 'rooms'])->name('page.rooms');
Route::get('/blogs', [HomeController::class, 'blogs'])->name('page.blogs');
Route::get('/blog-details', [HomeController::class, 'blogDetails'])->name('page.blogDetails');
Route::get('/services', [HomeController::class, 'services'])->name('page.services');
Route::get('/activity', [HomeController::class, 'activity'])->name('page.activity');
Route::post('/send-contact', [HomeController::class, 'sendContact'])->name('send.contact');


Route::get('/checkout', function () {
    return view('frontend.checkout');
})->name('checkout');

Route::get('/clear-cache-xyz123', function () {
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    \Artisan::call('route:clear');
    \Artisan::call('view:clear');

    return 'All caches cleared successfully!';
});