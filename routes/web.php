<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/**
 * Public Informational Routes
 */
Route::get('/', \App\Livewire\Public\Menu::class)->name('home');
Route::get('/our-story', [PageController::class, 'story'])->name('our.story');
Route::get('/catering', [PageController::class, 'catering'])->name('catering');

// Support & Legal Pages
Route::get('/support', [PageController::class, 'support'])->name('support');
Route::get('/payment-faq', [PageController::class, 'paymentFaq'])->name('payment.faq');
Route::get('/delivery-info', [PageController::class, 'deliveryInfo'])->name('delivery.info');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/refund-policy', [PageController::class, 'refund'])->name('refund');

// Interactive Public Pages
Route::get('/track-order', \App\Livewire\Public\TrackOrder::class)->name('track.order');
Route::get('/become-a-rider', \App\Livewire\Public\BecomeRider::class)->name('become.rider');

/**
 * Auth Protected Routes
 */
Route::middleware(['auth'])->group(function () {
    
    // CUSTOMER PORTAL
    Route::middleware(['role:customer'])->prefix('my')->group(function () {
        Route::get('/orders', \App\Livewire\Customer\OrderList::class)->name('customer.orders');
        Route::get('/checkout', \App\Livewire\Customer\Checkout::class)->name('checkout');
    });

    // RIDER CONSOLE
    Route::middleware(['role:rider'])->prefix('delivery')->group(function () {
        Route::get('/dashboard', \App\Livewire\Rider\Dashboard::class)->name('rider.dashboard');
        Route::get('/active', \App\Livewire\Rider\ActiveJob::class)->name('rider.active');
    });

    // ADMIN HUB (Secure Agency-Grade Control)
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', \App\Livewire\Admin\AdminDashboard::class)->name('admin.dashboard');
        Route::get('/menu', \App\Livewire\Admin\MenuManager::class)->name('admin.menu');
        Route::get('/offers', \App\Livewire\Admin\OfferManager::class)->name('admin.offers');
        Route::get('/orders', \App\Livewire\Admin\OrderHub::class)->name('admin.orders');
        Route::get('/kitchen', \App\Livewire\Admin\ManageKitchen::class)->name('admin.kitchen');
    });

});

// Standard Laravel Auth routes
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');