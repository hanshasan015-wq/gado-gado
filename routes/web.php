<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// PUBLIC
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

// ADMIN
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedback;

// PELANGGAN
use App\Http\Controllers\Pelanggan\CartController;
use App\Http\Controllers\Pelanggan\CheckoutController;
use App\Http\Controllers\Pelanggan\OrderController as PelangganOrder;
use App\Http\Controllers\CategoryPageController;
use App\Http\Controllers\Pelanggan\FeedbackController as PelangganFeedback;

// TAMBAHAN (WAJIB)
use App\Http\Controllers\Pelanggan\PaymentController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Landing page utama
Route::get('/', function () {
    return view('landing.index');
})->name('home');

// Halaman statis
Route::get('/about', function () {
    return view('landing.about');
})->name('about');

Route::get('/owner', function () {
    return view('landing.owner');
})->name('owner');


/*
|--------------------------------------------------------------------------
| PRODUCT (GLOBAL DETAIL)
|--------------------------------------------------------------------------
*/
Route::get('/product/{id}', [ProductController::class, 'show'])
    ->name('product.show');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PELANGGAN AREA
    |--------------------------------------------------------------------------
    */
    Route::prefix('pelanggan')->name('pelanggan.')->group(function () {

        // HOME
        Route::get('/home', function () {
            $products = \App\Models\Product::with('category')->get();
            return view('pelanggan.home', compact('products'));
        })->name('home');

        // PRODUCT DETAIL
        Route::get('/product/{id}', [ProductController::class, 'show'])
            ->name('product-detail');

        // CATEGORY
        Route::get('/categories', [CategoryPageController::class, 'index'])
            ->name('categories');

        Route::get('/categories/{slug}', [CategoryPageController::class, 'show'])
            ->name('categories.show');

        // CART
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart');

        Route::get('/cart/add/{id}', [CartController::class, 'add'])
            ->name('cart.add');

        Route::get('/cart/remove/{id}', [CartController::class, 'remove'])
            ->name('cart.remove');

        Route::get('/cart/increase/{id}', [CartController::class, 'increase'])
            ->name('cart.increase');

        Route::get('/cart/decrease/{id}', [CartController::class, 'decrease'])
            ->name('cart.decrease');

        // CHECKOUT
        Route::post('/checkout', [CheckoutController::class, 'checkout'])
            ->name('checkout');

        // ORDER HISTORY
        Route::get('/orders', [PelangganOrder::class, 'index'])
            ->name('orders');

        Route::delete('/orders/{id}', [PelangganOrder::class, 'destroy'])
        ->name('orders.destroy');

        // DETAIL ORDER (FIX DI SINI 🔥)
        Route::get('/orders/{id}', [PelangganOrder::class, 'show'])
            ->name('orders.show');

        // PAYMENT
        Route::post('/payment/confirm/{id}', [PaymentController::class, 'confirm'])
            ->name('payment.confirm');

        Route::post('/payment/upload/{id}', [PaymentController::class, 'upload'])
            ->name('payment.upload');

           // FEEDBACK
        Route::get('/feedback/create', [PelangganFeedback::class, 'create'])
            ->name('feedback.create');

        Route::post('/feedback', [PelangganFeedback::class, 'store'])
            ->name('feedback.store');

        Route::get('/feedback', [PelangganFeedback::class, 'index'])
            ->name('feedback.index');

        Route::delete('/feedback/{id}', [PelangganFeedback::class, 'destroy'])
        ->name('feedback.destroy');

        Route::get('/feedback/read/{id}', [PelangganFeedback::class, 'markAsRead'])
            ->name('feedback.read');
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->middleware(['is_admin'])
        ->as('admin.')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // PRODUCTS
            Route::resource('products', AdminProduct::class)
                ->except(['show']);

            // CATEGORIES
            Route::resource('categories', AdminCategory::class)
                ->except(['show']);

            // USERS
            Route::resource('users', AdminUser::class)
                ->except(['show']);

            // ORDERS
            Route::get('/orders', [AdminOrder::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{id}', [AdminOrder::class, 'show'])
                ->name('orders.show');

            Route::post('/orders/{id}/update-status', [AdminOrder::class, 'updateStatus'])
                ->name('orders.updateStatus');

            // FEEDBACK
            Route::get('/feedback', [AdminFeedback::class, 'index'])
            ->name('feedback.index');
            Route::post('/feedback/{id}/read', [AdminFeedback::class, 'markAsRead'])
            ->name('feedback.read');
            // BALAS FEEDBACK 🔥
            Route::get('/feedback/{id}/reply', [AdminFeedback::class, 'replyForm'])
                ->name('feedback.reply');

            Route::post('/feedback/{id}/reply', [AdminFeedback::class, 'replyStore'])
                ->name('feedback.reply.store');

            Route::delete('/feedback/{id}', [AdminFeedback::class, 'destroy'])
            ->name('feedback.destroy');
        });

});