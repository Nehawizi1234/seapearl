<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\OfferBannerController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\BookingController as FrontBookingController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\CouponController as FrontCouponController;
use App\Http\Controllers\Admin\NotificationController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;



Route::get('/run-optimize-xyz', function () {
    Artisan::call('optimize'); 
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');
    return 'Optimized!';
});
// ==================== PUBLIC FRONTEND ====================
Route::get('/', [HomeController::class, 'home'])->name('page.main');
Route::get('/about', [HomeController::class, 'about'])->name('page.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('page.contact');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('page.gallery');
Route::get('/rooms', [HomeController::class, 'rooms'])->name('page.rooms');
Route::get('/room_details/{slug?}', [HomeController::class, 'roomdetails'])->name('page.roomdetails');
Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');
Route::post('/check-availability', [FrontBookingController::class, 'checkAvailability'])
    ->name('booking.check-availability');

Route::get('/api/room-info/{room}', [FrontBookingController::class, 'roomInfo'])
    ->name('api.room-info');

Route::post('/booking/store', [FrontBookingController::class, 'store'])
    ->name('booking.store');
// Coupon Apply (Frontend)
Route::post('/apply-coupon', [FrontCouponController::class, 'apply'])
    ->name('coupon.apply');
// Razorpay — Order create & Webhook
Route::post('/razorpay/create-order', [FrontBookingController::class, 'createRazorpayOrder'])
    ->name('razorpay.create-order');

Route::post('/razorpay/webhook', [FrontBookingController::class, 'razorpayWebhook'])
    ->name('razorpay.webhook');
Route::get('/payment-link/callback', [FrontBookingController::class, 'paymentLinkCallback'])
    ->name('payment-link.callback');
Route::get('/booking/success/{ref}', [FrontBookingController::class, 'success'])
    ->name('booking.success');
Route::get('/blogs', [HomeController::class, 'blogs'])->name('page.blogs');
Route::get('/blog-details/{slug?}', [HomeController::class, 'blogDetails'])->name('page.blogDetails');
Route::get('/services', [HomeController::class, 'services'])->name('page.services');
Route::get('/activity', [HomeController::class, 'activity'])->name('page.activity');
Route::post('/send-contact', [HomeController::class, 'sendContact'])->name('send.contact');
Route::post('/cab-booking', [HomeController::class, 'sendCabBooking'])->name('send.cab');
Route::post('/ferry-booking', [HomeController::class, 'sendFerryBooking'])->name('send.ferry');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('page.terms');
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('page.privacy');
// ==================== ADMIN (BACKEND) ====================
Route::middleware('auth')->prefix('backend')->name('backend.')->group(function () {
    // ==================== ADMIN PROFILE / ACCOUNT ====================
    Route::get('/profile', [\App\Http\Controllers\Backend\ProfileController::class, 'view'])->name('profile.view');
    Route::get('/account-settings', [\App\Http\Controllers\Backend\ProfileController::class, 'settings'])->name('account.settings');
    Route::put('/profile/update', [\App\Http\Controllers\Backend\ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Backend\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/header', [\App\Http\Controllers\Admin\SettingController::class, 'header'])->name('header.edit');
    Route::put('/header', [\App\Http\Controllers\Admin\SettingController::class, 'headerUpdate'])->name('header.update');
    // Footer Settings
    Route::get('/footer', [\App\Http\Controllers\Admin\SettingController::class, 'footer'])->name('footer.edit');
    Route::put('/footer', [\App\Http\Controllers\Admin\SettingController::class, 'footerUpdate'])->name('footer.update');

    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}/content', [PageController::class, 'editContent'])->name('pages.content');
    Route::put('/pages/{page}/content', [PageController::class, 'saveContent'])->name('pages.content.save');
    Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

    Route::get('/contact-submissions', [ContactSubmissionController::class, 'index'])->name('contact-submissions.index');
    Route::get('/cab-submissions', [ContactSubmissionController::class, 'index'])->name('cab-submissions.index');
    Route::get('/ferry-submissions', [ContactSubmissionController::class, 'index'])->name('ferry-submissions.index');
    Route::get('/contact-submissions/{submission}', [ContactSubmissionController::class, 'show'])->name('contact-submissions.show');
    Route::delete('/contact-submissions/{submission}', [ContactSubmissionController::class, 'destroy'])->name('contact-submissions.destroy');

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::put('/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    Route::post('/blogs/upload-image', [BlogController::class, 'uploadEditorImage'])
        ->name('blogs.upload-image');
    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Offer Banners
    Route::get('/offer-banners', [OfferBannerController::class, 'index'])->name('offer-banners.index');
    Route::post('/offer-banners', [OfferBannerController::class, 'store'])->name('offer-banners.store');
    Route::put('/offer-banners/{banner}', [OfferBannerController::class, 'update'])->name('offer-banners.update');
    Route::delete('/offer-banners/{banner}', [OfferBannerController::class, 'destroy'])->name('offer-banners.destroy');
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    // Rooms
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
    Route::get('/rooms/{room}/edit-data', [RoomController::class, 'editData'])->name('rooms.edit-data');

    // Bookings
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/confirm', [AdminBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/refund', [AdminBookingController::class, 'refund'])->name('bookings.refund');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/bookings/{booking}/mark-completed', [AdminBookingController::class, 'markCompleted'])
        ->name('bookings.mark-completed');
    Route::post('/bookings/{booking}/update-payment', [AdminBookingController::class, 'updatePayment'])->name('bookings.update-payment');
    Route::post('/bookings/{booking}/generate-payment-link', [AdminBookingController::class, 'generatePaymentLink'])->name('bookings.generate-payment-link');
    // Invoice
    Route::get('/bookings/{booking}/invoice', [InvoiceController::class, 'download'])
        ->name('bookings.invoice');
    Route::get('/bookings/{booking}/invoice-preview', [InvoiceController::class, 'preview'])
        ->name('bookings.invoice-preview');
    // ==================== NOTIFICATIONS ====================
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.mark-all-read');


    // Coupons
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [AdminCouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');
});

// Old /dashboard → redirect
Route::get('/dashboard', function () {
    return redirect('/backend/dashboard');
})->middleware('auth')->name('dashboard');

require __DIR__ . '/auth.php';
