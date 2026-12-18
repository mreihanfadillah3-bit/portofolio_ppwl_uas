<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactAdminController;

require __DIR__.'/auth.php';

// === SECTION REIHAN (PUBLIC CATALOG) ===


// === SECTION FARREL (ADMIN PANEL) ===


// === SECTION ESQI (CONTACT & ADMIN CONTACTS) ===

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact.index');

Route::post('/contact', [ContactController::class, 'store'])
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