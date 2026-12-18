<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\PortfolioController;

require __DIR__.'/auth.php';

// === SECTION REIHAN (PUBLIC CATALOG) ===
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/items', [PortfolioController::class, 'index'])->name('items.index');
Route::get('/items/{project:slug}', [PortfolioController::class, 'show'])->name('items.show');


// === SECTION FARREL (ADMIN PANEL) ===

Route::prefix('post')
    ->name('post.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Statistik Admin
        Route::get('/statistics', [StatisticsController::class, 'index'])
            ->name('statistics');

        // CRUD Item Portofolio
        Route::resource('items', ProjectController::class)
            ->parameters(['items' => 'project'])
            ->except(['show']);

        // Upload Galeri
        Route::post(
            '/items/{project}/images',
            [ProjectGalleryController::class, 'store']
        )->name('items.images.store');

        // Hapus Galeri
        Route::delete(
            '/items/{project}/images/{image}',
            [ProjectGalleryController::class, 'destroy']
        )->name('items.images.destroy');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // Pesan Masuk Admin (/post/contacts)
        Route::get('/contacts', [ContactAdminController::class, 'index'])
            ->name('contacts.index');
        Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
            ->name('contacts.show');

    });


// === SECTION ESQI (CONTACT & ADMIN CONTACTS) ===

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/contacts', [ContactAdminController::class, 'index'])
            ->name('contacts.index');

        Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
            ->name('contacts.show');

        Route::patch('/contacts/{contact}/read', [ContactAdminController::class, 'markAsRead'])
            ->name('contacts.read');

        Route::delete('/contacts/{contact}', [ContactAdminController::class, 'destroy'])
            ->name('contacts.destroy');
    });