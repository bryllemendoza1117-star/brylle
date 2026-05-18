<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Shop Routes
Route::prefix('shop')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('shop.index');
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('shop.show');
});

// Cart Routes
Route::middleware('auth')->group(function () {
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/{cart}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    });

    // Order Routes
    Route::prefix('orders')->group(function () {
        Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
        Route::post('/store', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('orders.show');
    });

    // Address Routes
    Route::prefix('addresses')->group(function () {
        Route::get('/', [AddressController::class, 'index'])->name('addresses.index');
        Route::get('/create', [AddressController::class, 'create'])->name('addresses.create');
        Route::post('/', [AddressController::class, 'store'])->name('addresses.store');
        Route::get('/{address}/edit', [AddressController::class, 'edit'])->name('addresses.edit');
        Route::patch('/{address}', [AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    });

    // Seller Routes
    Route::prefix('seller/products')->group(function () {
        Route::get('/create', [ProductController::class, 'create'])->name('seller.products.create');
        Route::post('/', [ProductController::class, 'store'])->name('seller.products.store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('seller.products.edit');
        Route::patch('/{product}', [ProductController::class, 'update'])->name('seller.products.update');
    });

    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::prefix('products')->group(function () {
            Route::get('/pending', [AdminController::class, 'pendingProducts'])->name('admin.products.pending');
            Route::post('/{product}/approve', [AdminController::class, 'approveProduct'])->name('admin.products.approve');
            Route::post('/{product}/reject', [AdminController::class, 'rejectProduct'])->name('admin.products.reject');
        });

        Route::prefix('orders')->group(function () {
            Route::get('/', [AdminController::class, 'orders'])->name('admin.orders.index');
            Route::post('/{order}/approve', [AdminController::class, 'approveOrder'])->name('admin.orders.approve');
            Route::post('/{order}/reject', [AdminController::class, 'rejectOrder'])->name('admin.orders.reject');
            Route::post('/{order}/ship', [AdminController::class, 'shipOrder'])->name('admin.orders.ship');
            Route::post('/{order}/deliver', [AdminController::class, 'deliverOrder'])->name('admin.orders.deliver');
        });
    });
});

require __DIR__.'/auth.php';
