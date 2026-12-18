<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\TagApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    Route::get('/items', [ProjectApiController::class, 'index'])
        ->name('api.items.index');

    Route::get('/items/{slug}', [ProjectApiController::class, 'show'])
        ->name('api.items.show');

    Route::get('/projects', [ProjectApiController::class, 'index'])
        ->name('api.projects.index');

    Route::get('/projects/{slug}', [ProjectApiController::class, 'show'])
        ->name('api.projects.show');

    Route::get('/categories', [CategoryApiController::class, 'index'])
        ->name('api.categories.index');

    Route::get('/tags', [TagApiController::class, 'index'])
        ->name('api.tags.index');
});
