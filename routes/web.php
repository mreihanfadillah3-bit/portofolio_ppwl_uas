<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;

require __DIR__.'/auth.php';


// === SECTION REIHAN (PUBLIC CATALOG) ===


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

    });


// === SECTION ESQI (CONTACT & ADMIN CONTACTS) ===