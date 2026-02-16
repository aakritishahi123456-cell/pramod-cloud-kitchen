<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\MenuManagementController;
use App\Http\Controllers\Admin\RiderManagementController;
use App\Http\Controllers\Admin\ReviewManagementController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DiscountManagementController;

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/metrics', [DashboardController::class, 'metrics'])->name('metrics');
    Route::get('/real-time', [DashboardController::class, 'realTime'])->name('real-time');
    
    // Order Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderManagementController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderManagementController::class, 'show'])->name('show');
        Route::post('/{order}/assign-rider', [OrderManagementController::class, 'assignRider'])->name('assign-rider');
        Route::post('/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('update-status');
        Route::post('/{order}/resend-notification', [OrderManagementController::class, 'resendNotification'])->name('resend-notification');
        Route::get('/statistics', [OrderManagementController::class, 'statistics'])->name('statistics');
    });
    
    // Menu Management
    Route::prefix('menu')->name('menu.')->group(function () {
        Route::get('/', [MenuManagementController::class, 'index'])->name('index');
        Route::get('/{menuItem}', [MenuManagementController::class, 'show'])->name('show');
        Route::get('/{menuItem}/edit', [MenuManagementController::class, 'edit'])->name('edit');
        Route::post('/', [MenuManagementController::class, 'store'])->name('store');
        Route::put('/{menuItem}', [MenuManagementController::class, 'update'])->name('update');
        Route::post('/{menuItem}/toggle-availability', [MenuManagementController::class, 'toggleAvailability'])->name('toggle-availability');
        Route::post('/{menuItem}/upload-image', [MenuManagementController::class, 'uploadImage'])->name('upload-image');
        Route::delete('/{menuItem}/images/{imageId}', [MenuManagementController::class, 'deleteImage'])->name('delete-image');
        Route::delete('/{menuItem}', [MenuManagementController::class, 'destroy'])->name('destroy');
        Route::get('/categories', [MenuManagementController::class, 'categories'])->name('categories');
    });
    
    // Discount Management
    Route::prefix('discounts')->name('discounts.')->group(function () {
        Route::get('/', [DiscountManagementController::class, 'index'])->name('index');
        Route::post('/', [DiscountManagementController::class, 'store'])->name('store');
        Route::put('/{discount}', [DiscountManagementController::class, 'update'])->name('update');
        Route::delete('/{discount}', [DiscountManagementController::class, 'destroy'])->name('destroy');
        Route::post('/{discount}/toggle', [DiscountManagementController::class, 'toggle'])->name('toggle');
        Route::get('/{discount}/edit', [DiscountManagementController::class, 'edit'])->name('edit');
        Route::post('/{discount}/duplicate', [DiscountManagementController::class, 'duplicate'])->name('duplicate');
        Route::get('/statistics', [DiscountManagementController::class, 'statistics'])->name('statistics');
    });
    
    // Rider Management
    Route::prefix('riders')->name('riders.')->group(function () {
        Route::get('/', [RiderManagementController::class, 'index'])->name('index');
        Route::get('/{riderProfile}', [RiderManagementController::class, 'show'])->name('show');
        Route::put('/{riderProfile}', [RiderManagementController::class, 'update'])->name('update');
        Route::post('/{riderProfile}/toggle-availability', [RiderManagementController::class, 'toggleAvailability'])->name('toggle-availability');
        Route::get('/{riderProfile}/performance', [RiderManagementController::class, 'performance'])->name('performance');
        Route::get('/{riderProfile}/delivery-history', [RiderManagementController::class, 'deliveryHistory'])->name('delivery-history');
        Route::get('/statistics', [RiderManagementController::class, 'statistics'])->name('statistics');
    });
    
    // Review Management
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [ReviewManagementController::class, 'index'])->name('index');
        Route::get('/{review}', [ReviewManagementController::class, 'show'])->name('show');
        Route::post('/{review}/approve', [ReviewManagementController::class, 'approve'])->name('approve');
        Route::delete('/{review}', [ReviewManagementController::class, 'destroy'])->name('destroy');
        Route::get('/statistics', [ReviewManagementController::class, 'statistics'])->name('statistics');
        Route::post('/bulk-approve', [ReviewManagementController::class, 'bulkApprove'])->name('bulk-approve');
        Route::post('/bulk-delete', [ReviewManagementController::class, 'bulkDelete'])->name('bulk-delete');
    });
    
    // Analytics
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
        Route::get('/revenue', [AnalyticsController::class, 'revenue'])->name('revenue');
        Route::get('/top-items', [AnalyticsController::class, 'topItems'])->name('top-items');
        Route::get('/export', [AnalyticsController::class, 'export'])->name('export');
        Route::get('/customers', [AnalyticsController::class, 'customers'])->name('customers');
    });
    
    // CMS
    Route::prefix('cms')->name('cms.')->group(function () {
        Route::get('/', [CmsController::class, 'index'])->name('index');
        Route::post('/save', [CmsController::class, 'save'])->name('save');
        Route::get('/section', [CmsController::class, 'getSection'])->name('get-section');
        Route::post('/update-homepage', [CmsController::class, 'updateHomepage'])->name('update-homepage');
        Route::post('/update-faq', [CmsController::class, 'updateFaq'])->name('update-faq');
        Route::post('/update-support', [CmsController::class, 'updateSupport'])->name('update-support');
        Route::post('/update-about', [CmsController::class, 'updateAbout'])->name('update-about');
        Route::post('/preview', [CmsController::class, 'preview'])->name('preview');
    });
});
