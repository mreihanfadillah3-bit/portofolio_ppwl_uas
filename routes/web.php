<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

require __DIR__.'/auth.php';


Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/items', [PortfolioController::class, 'index'])->name('items.index');
Route::get('/items/{project:slug}', [PortfolioController::class, 'show'])->name('items.show');


// === SECTION FARREL (ADMIN PANEL) ===


// === SECTION ESQI (CONTACT & ADMIN CONTACTS) ===