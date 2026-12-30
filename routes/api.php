<?php

use App\Http\Controllers\Api\ContentApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/categories', [ContentApiController::class, 'categories']);
    Route::get('/articles', [ContentApiController::class, 'articles']);
    Route::get('/articles/{slug}', [ContentApiController::class, 'article']);
    Route::get('/templates', [ContentApiController::class, 'templates']);
    Route::get('/tools', [ContentApiController::class, 'tools']);
    Route::get('/search', [ContentApiController::class, 'search']);
});
