<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProjectApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    Route::get('/projects', [ProjectApiController::class, 'index'])
        ->name('api.projects.index');

    Route::get('/projects/{slug}', [ProjectApiController::class, 'show'])
        ->name('api.projects.show');

    Route::get('/categories', [CategoryApiController::class, 'index'])
        ->name('api.categories.index');
});
