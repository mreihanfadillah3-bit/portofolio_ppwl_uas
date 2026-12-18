<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\PortfolioController;

require __DIR__.'/auth.php';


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

    });


// === SECTION ESQI (CONTACT & ADMIN CONTACTS) ===