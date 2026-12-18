
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ColorController;





Route::get('/', function () {
    return view('home.index');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Admin Management
Route::prefix('admin')->name('admin.')->group(function () {

    // Category Management
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Brand Management
    Route::resource('brands', BrandController::class)
        ->except(['show']);

    // Feature Management
    Route::resource('features', FeatureController::class)
        ->except(['show']);

    // Product Management
    Route::resource('products', ProductController::class)
        ->except(['show']);

    Route::resource('colors', ColorController::class)->except(['show']);

    // Product Image Management
    Route::get('products/{product}/images', [ProductImageController::class, 'index'])
        ->name('products.images.index');


    Route::get('products/{product}', [ProductController::class, 'show'])
        ->name('products.show');

    Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
        ->name('products.toggle-status');

    Route::post('products/{product}/images/main', [ProductImageController::class, 'updateMainImage'])
        ->name('products.images.main.update');

    Route::delete('products/{product}/images/main', [ProductImageController::class, 'destroyMainImage'])
        ->name('products.images.main.destroy');

    Route::post('products/{product}/images/gallery', [ProductImageController::class, 'storeGallery'])
        ->name('products.images.gallery.store');

    Route::delete('products/{product}/images/gallery/{image}', [ProductImageController::class, 'destroyGallery'])
        ->name('products.images.gallery.destroy');
});
