<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LanguageController;

// Language Switcher
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/products', [StorefrontController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [StorefrontController::class, 'productDetail'])->name('products.show');

// SEO
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\n\nSitemap: " . url('/sitemap.xml');
    return response($content, 200)->header('Content-Type', 'text/plain');
});

// Public Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/cities', [\App\Http\Controllers\CheckoutController::class, 'getCities'])->name('checkout.cities');
Route::post('/checkout/cost', [\App\Http\Controllers\CheckoutController::class, 'getCost'])->name('checkout.cost');
Route::post('/checkout', [\App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{order}', [\App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/finish/{order}', [\App\Http\Controllers\CheckoutController::class, 'finish'])->name('checkout.finish');
Route::get('/checkout/failed/{order}', [\App\Http\Controllers\CheckoutController::class, 'failed'])->name('checkout.failed');

// Track Order
Route::get('/track-order', [\App\Http\Controllers\TrackOrderController::class, 'index'])->name('track.index');
Route::post('/track-order', [\App\Http\Controllers\TrackOrderController::class, 'track'])->name('track.process');

Route::middleware(['auth'])->group(function () {
    // Customer Orders
    Route::get('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Customer\OrderController::class, 'show'])->name('orders.show');
});

// Midtrans Webhook
Route::post('/payment/notification', [\App\Http\Controllers\PaymentController::class, 'notification'])->name('payment.notification');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('livewire-page', ['component' => 'admin.dashboard']))->name('dashboard');
    Route::get('/categories', fn () => view('livewire-page', ['component' => 'admin.category.index']))->name('categories.index');
    Route::get('/products', fn () => view('livewire-page', ['component' => 'admin.product.index']))->name('products.index');
    Route::get('/orders', fn () => view('livewire-page', ['component' => 'admin.order.index']))->name('orders.index');
    Route::get('/orders/{order}', fn (\App\Models\Order $order) => view('livewire-page', ['component' => 'admin.order.show', 'params' => ['order' => $order]]))->name('orders.show');

    // Admin Customers
    Route::get('/customers', fn () => view('livewire-page', ['component' => 'admin.customer.index']))->name('customers.index');
    Route::get('/customers/{user}', fn (\App\Models\User $user) => view('livewire-page', ['component' => 'admin.customer.show', 'params' => ['user' => $user]]))->name('customers.show');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Addresses
    Route::resource('addresses', \App\Http\Controllers\Customer\AddressController::class)->except(['show']);
});

require __DIR__.'/auth.php';
