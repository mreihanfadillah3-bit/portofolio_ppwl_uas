<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\CategoryController;

require __DIR__.'/auth.php';


// === SECTION REIHAN (PUBLIC CATALOG) ===


// === SECTION FARREL (ADMIN PANEL) ===
// === SECTION FARREL (ADMIN PANEL) ===

Route::prefix('post')
    ->name('post.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('items', ProjectController::class)
            ->parameters(['items' => 'project'])
            ->except(['show']);

        // Upload gambar galeri
        Route::post(
            '/items/{project}/images',
            [ProjectGalleryController::class, 'store']
        )->name('items.images.store');

        // Hapus gambar galeri
        Route::delete(
            '/items/{project}/images/{image}',
            [ProjectGalleryController::class, 'destroy']
        )->name('items.images.destroy');

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

    });


// === SECTION ESQI (CONTACT & ADMIN CONTACTS) ===