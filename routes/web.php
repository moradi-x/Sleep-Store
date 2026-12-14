
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Category Management
Route::prefix('admin')->name('admin.')->group(function () {
Route::resource('categories', CategoryController::class)->except(['show']);});
