<?php

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Public (no auth required)
|--------------------------------------------------------------------------
|
| Base URL: /api
|
| GET  /api/products            → paginated product list
| GET  /api/products/{id}       → single product (with supplier & inventory)
| GET  /api/suppliers           → all active suppliers
| GET  /api/categories          → all product categories
|
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Public product endpoints
    Route::get('products',         [ProductApiController::class, 'index'])     ->name('products.index');
    Route::get('products/{product}',[ProductApiController::class, 'show'])     ->name('products.show');

    // Public supplier endpoint
    Route::get('suppliers',        [ProductApiController::class, 'suppliers']) ->name('suppliers.index');

    // Public categories endpoint
    Route::get('categories',       [ProductApiController::class, 'categories'])->name('categories.index');
});

// Versioned alias so /api/products also works (no prefix)
Route::get('products',          [ProductApiController::class, 'index']);
Route::get('products/{product}',[ProductApiController::class, 'show']);
Route::get('suppliers',         [ProductApiController::class, 'suppliers']);
Route::get('categories',        [ProductApiController::class, 'categories']);
