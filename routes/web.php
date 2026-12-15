
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;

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

});
