<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductDetailController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UmkmController;

use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\ProfilController;
use App\Http\Controllers\Seller\NotificationConAtroller;

use App\Http\Controllers\Buyer\CartController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UmkmController as AdminUmkm;
use App\Http\Controllers\Admin\UserController as AdminUser;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


/*
|--------------------------------------------------------------------------
| FRONTEND / LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/produk/{id}', [ProductDetailController::class, 'show'])
    ->name('produk.detail');


/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD REDIRECT
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        return redirect()->route('seller.dashboard');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | UMKM REGISTRATION
    |--------------------------------------------------------------------------
    */

    Route::get('/umkm/create', [UmkmController::class, 'create'])
        ->name('umkm.create');

    Route::post('/umkm/store', [UmkmController::class, 'store'])
        ->name('umkm.store');


    /*
    |--------------------------------------------------------------------------
    | PROFILE USER
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});


/*
|--------------------------------------------------------------------------
| SELLER ROUTES
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| SELLER ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('seller')
    ->middleware(['auth'])
    ->name('seller.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | SELLER DASHBOARD
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', function () {
            return view('seller.dashboard');
        })->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | NOTIFICATION
        |--------------------------------------------------------------------------
        */
        Route::get('/notification', [App\Http\Controllers\Seller\NotificationController::class, 'edit'])
             ->name('notification.edit');

        Route::post('/notification', [App\Http\Controllers\Seller\NotificationController::class, 'update'])
             ->name('notification.update');

        /*
        |--------------------------------------------------------------------------
        | SELLER PROFILE
        |--------------------------------------------------------------------------
        */
        Route::get('/profil', [ProfilController::class, 'edit'])
            ->name('profil.edit');

        Route::post('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        /*
        |--------------------------------------------------------------------------
        | UMKM MANAGEMENT
        |--------------------------------------------------------------------------
        */
        Route::prefix('umkm')
            ->name('umkm.')
            ->group(function () {

                Route::get('/', [UmkmController::class, 'index'])
                    ->name('index');

                Route::get('/create', [UmkmController::class, 'create'])
                    ->name('create');

                Route::post('/store', [UmkmController::class, 'store'])
                    ->name('store');

            });

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */
        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

        /*
        |--------------------------------------------------------------------------
        | ORDERS
        |--------------------------------------------------------------------------
        */
        Route::get('/orders', function () {
            return view('seller.orders');
        })->name('orders');

    });

/*
|--------------------------------------------------------------------------
| BUYER ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('buyer')
    ->middleware(['auth'])
    ->name('buyer.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('buyer.dashboard');
        })->name('dashboard');

        Route::get('/cart', function () {
            return view('buyer.cart');
        })->name('cart');

        Route::get('/checkout', function () {
            return view('buyer.checkout');
        })->name('checkout');
    });


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {

            $totalUmkm = \App\Models\Umkm::count();

            $pendingUmkm = \App\Models\Umkm::where('is_verified', false)
                ->count();

            $verifiedUmkm = \App\Models\Umkm::where('is_verified', true)
                ->count();

            $totalUser = \App\Models\User::count();

            return view('admin.dashboard', compact(
                'totalUmkm',
                'pendingUmkm',
                'verifiedUmkm',
                'totalUser'
            ));

        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI UMKM
        |--------------------------------------------------------------------------
        */

        Route::get('/umkm/verifikasi', [AdminUmkm::class, 'verifikasi'])
            ->name('umkm.verifikasi');


        /*
        |--------------------------------------------------------------------------
        | UMKM MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/umkm', [AdminUmkm::class, 'index'])
            ->name('umkm.index');

        Route::get('/umkm/{id}', [AdminUmkm::class, 'show'])
            ->name('umkm.show');

        Route::post('/umkm/{id}/verify', [AdminUmkm::class, 'verify'])
            ->name('umkm.verify');

        Route::post('/umkm/{id}/reject', [AdminUmkm::class, 'reject'])
            ->name('umkm.reject');

        Route::delete('/umkm/{id}', [AdminUmkm::class, 'destroy'])
            ->name('umkm.destroy');

        /*
        |--------------------------------------------------------------------------
        | USER MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [AdminUser::class, 'index'])
            ->name('user.index');

        Route::delete('/users/{id}', [AdminUser::class, 'destroy'])
            ->name('user.destroy');

        Route::post('/users/{id}/reset-password', [AdminUser::class, 'resetPassword'])
            ->name('user.reset-password');

   // MELIHAT SEMUA DATA (ganti yang lama)
Route::get('/semua-data', function () {
    $totalUser      = \App\Models\User::count();
    $totalUmkm      = \App\Models\Umkm::count();
    $totalVerified  = \App\Models\Umkm::where('is_verified', true)->count();
    $totalPending   = \App\Models\Umkm::where('is_verified', false)->count();
    $totalProduk    = class_exists(\App\Models\Product::class) 
                        ? \App\Models\Product::count() 
                        : 0;

    $umkms = \App\Models\Umkm::with('user')->latest()->get();
    $users = \App\Models\User::latest()->get();

    return view('admin.semua-data', compact(
        'totalUser', 'totalUmkm', 'totalVerified', 
        'totalPending', 'totalProduk', 'umkms', 'users'
    ));
    })->name('semua-data');
        
        Route::get('/users', [AdminUser::class, 'index'])
            ->name('user.index');

            // MANAJEMEN USER & SELLER
        Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])
            ->name('user.index');

        Route::delete('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])
            ->name('user.destroy');

        Route::post('/users/{id}/reset-password', [App\Http\Controllers\Admin\UserController::class, 'resetPassword'])
            ->name('user.reset-password');

    });