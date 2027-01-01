
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\StoreProductController;
use App\Http\Controllers\Admin\StoreSaleController;
use App\Http\Controllers\Admin\StoreSaleDashboardController;
use App\Http\Controllers\Admin\DiscountCampaignController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Home\AccountController;
use App\Http\Controllers\Home\AddressController;
use App\Http\Controllers\Home\ShopController;





Route::get('/', function () {
    return view('home.index');
});

// Customer Authentication Pages
Route::view('/login', 'home.auth.login')->name('login');
Route::view('/register', 'home.auth.register')->name('register');

// صفحه فراموشی رمز عبور
Route::view('/forgot-password', 'home.auth.forgot-password')
    ->name('password.request');



// Admin Management
Route::prefix('admin')
    ->name('admin.')
    // ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        // مدیریت حراج‌ها و کمپین‌های تخفیف
        Route::resource('discount-campaigns', DiscountCampaignController::class)
            ->parameters(['discount-campaigns' => 'discountCampaign']);

        Route::patch(
            'discount-campaigns/{discountCampaign}/toggle-status',
            [DiscountCampaignController::class, 'toggleStatus']
        )->name('discount-campaigns.toggle-status');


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


        // داشبورد فروش حضوری
        Route::get('store-sales/dashboard', [
            StoreSaleDashboardController::class,
            'index'
        ])->name('store-sales.dashboard');


        // مدیریت محصولات حضوری
        Route::resource('store-products', StoreProductController::class)
            ->parameters(['store-products' => 'storeProduct'])
            ->except(['show']);

        Route::patch('store-products/{storeProduct}/toggle-status', [
            StoreProductController::class,
            'toggleStatus'
        ])->name('store-products.toggle-status');

        Route::post('store-products/{storeProduct}/add-stock', [
            StoreProductController::class,
            'addStock'
        ])->name('store-products.add-stock');

        Route::get('store-products/{storeProduct}', [
            StoreProductController::class,
            'show'
        ])->name('store-products.show');


        // مدیریت فروش حضوری و فاکتورها
        Route::get('store-sales', [
            StoreSaleController::class,
            'index'
        ])->name('store-sales.index');

        Route::get('store-sales/create', [
            StoreSaleController::class,
            'create'
        ])->name('store-sales.create');

        Route::post('store-sales', [
            StoreSaleController::class,
            'store'
        ])->name('store-sales.store');


        // جستجوی محصولات برای افزودن به فاکتور
        Route::get('store-sales/search-products', [
            StoreSaleController::class,
            'searchProducts'
        ])->name('store-sales.search-products');


        // لغو فاکتور
        Route::patch('store-sales/{storeSale}/cancel', [
            StoreSaleController::class,
            'cancel'
        ])->name('store-sales.cancel');


        // نمایش فاکتور
        Route::get('store-sales/{storeSale}', [
            StoreSaleController::class,
            'show'
        ])->name('store-sales.show');


        // مدیریت بنرها
        Route::resource('banners', BannerController::class)->except(['show']);
    });



Route::post('/register/request-otp', [CustomerAuthController::class, 'requestRegisterOtp'])
    ->name('register.requestOtp');

Route::post('/register/verify-otp', [CustomerAuthController::class, 'verifyRegisterOtp'])
    ->name('register.verifyOtp');

Route::post('/login/request-otp', [CustomerAuthController::class, 'requestLoginOtp'])
    ->name('login.requestOtp');

Route::post('/login/verify-otp', [CustomerAuthController::class, 'verifyLoginOtp'])
    ->name('login.verifyOtp');


Route::post('/login/password', [CustomerAuthController::class, 'loginWithPassword'])
    ->name('login.password');

Route::post('/password/request-otp', [CustomerAuthController::class, 'requestPasswordResetOtp'])
    ->name('password.requestOtp');

Route::post('/password/reset', [CustomerAuthController::class, 'resetPassword'])
    ->name('password.reset');

Route::post('/logout', [CustomerAuthController::class, 'logout'])
    ->name('logout');


// account
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/account', [AccountController::class, 'dashboard'])
        ->name('account.dashboard');

    Route::get('/account/profile', [AccountController::class, 'profile'])
        ->name('account.profile');

    Route::patch('/account/profile', [AccountController::class, 'updateProfile'])
        ->name('account.profile.update');

    Route::get('/account/address', [AddressController::class, 'index'])
        ->name('account.address');

    Route::post('/account/address', [AddressController::class, 'store'])
        ->name('account.address.store');

    Route::delete('/account/address', [AddressController::class, 'destroy'])
        ->name('account.address.destroy');

    Route::post('/account/logout', [AccountController::class, 'logout'])
        ->name('account.logout');
});



Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');



Route::get('/products', [ShopController::class, 'index'])
    ->name('shop.index');