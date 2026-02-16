<?php

use Illuminate\Support\Facades\Route;

// Image serving routes (secure)
Route::get('/images/{path}', [App\Http\Controllers\ImageController::class, 'showImage'])
    ->name('images.show')
    ->where('path', '.*');

Route::get('/images/thumbnail/{path}', [App\Http\Controllers\ImageController::class, 'showThumbnail'])
    ->name('images.thumbnail')
    ->where('path', '.*');
