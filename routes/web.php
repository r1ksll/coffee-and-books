<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/subscribe', [App\Http\Controllers\HomeController::class, 'subscribe'])->name('subscribe');

Route::get('/about_us', [App\Http\Controllers\HomeController::class, 'about_us'])->name('about_us');

Route::get('/events_page', [App\Http\Controllers\HomeController::class, 'events_page'])->name('events_page');

Route::get('/contacts', [App\Http\Controllers\HomeController::class, 'contacts'])->name('contacts');


Route::get('/reviews-list', [App\Http\Controllers\HomeController::class, 'reviewsPage'])->name('reviews.page');
Route::post('/reviews-store', [App\Http\Controllers\HomeController::class, 'storeReview'])->middleware('auth')->name('reviews.store');

Route::get('/order', [App\Http\Controllers\HomeController::class, 'checkoutPage'])->name('order.show');
Route::post('/order', [App\Http\Controllers\HomeController::class, 'storeOrder'])->name('order.store');


Route::get('/cart', [App\Http\Controllers\HomeController::class, 'cartPage'])->name('cart.show');
Route::post('/cart/add', [App\Http\Controllers\HomeController::class, 'addToCart'])->name('cart.add');
Route::delete('/cart/remove/{id}', [App\Http\Controllers\HomeController::class, 'removeFromCart'])->name('cart.remove');

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

require __DIR__.'/auth.php';

Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/menu/{slug}', [HomeController::class, 'productShow'])->name('product.show');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/reviews', [App\Http\Controllers\AdminController::class, 'reviews'])->name('admin.reviews');
    Route::post('/reviews/{id}/approve', [App\Http\Controllers\AdminController::class, 'approveReview'])->name('admin.reviews.approve');
    Route::delete('/reviews/{id}', [App\Http\Controllers\AdminController::class, 'deleteReview'])->name('admin.reviews.delete');

Route::get('/products', [App\Http\Controllers\AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [App\Http\Controllers\AdminController::class, 'productCreate'])->name('admin.products.create');
    Route::post('/products', [App\Http\Controllers\AdminController::class, 'productStore'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [App\Http\Controllers\AdminController::class, 'productEdit'])->name('admin.products.edit');
    Route::put('/products/{id}', [App\Http\Controllers\AdminController::class, 'productUpdate'])->name('admin.products.update');
    Route::delete('/products/{id}', [App\Http\Controllers\AdminController::class, 'productDelete'])->name('admin.products.delete');
    
    
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('admin.orders');
    Route::put('/orders/{id}/status', [App\Http\Controllers\AdminController::class, 'orderStatus'])->name('admin.orders.status');
    Route::post('/orders/{id}/notify', [App\Http\Controllers\AdminController::class, 'orderNotify'])->name('admin.orders.notify');
    
   
    Route::get('/events', [App\Http\Controllers\AdminController::class, 'events'])->name('admin.events');
    Route::get('/events/create', [App\Http\Controllers\AdminController::class, 'eventCreate'])->name('admin.events.create');
    Route::post('/events', [App\Http\Controllers\AdminController::class, 'eventStore'])->name('admin.events.store');
    Route::get('/events/{id}/edit', [App\Http\Controllers\AdminController::class, 'eventEdit'])->name('admin.events.edit');
    Route::put('/events/{id}', [App\Http\Controllers\AdminController::class, 'eventUpdate'])->name('admin.events.update');
    Route::delete('/events/{id}', [App\Http\Controllers\AdminController::class, 'eventDelete'])->name('admin.events.delete');
    
    
    Route::get('/reviews', [App\Http\Controllers\AdminController::class, 'reviews'])->name('admin.reviews');
    Route::post('/reviews/{id}/approve', [App\Http\Controllers\AdminController::class, 'approveReview'])->name('admin.reviews.approve');
    Route::delete('/reviews/{id}', [App\Http\Controllers\AdminController::class, 'deleteReview'])->name('admin.reviews.delete');
    
    
    Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [App\Http\Controllers\AdminController::class, 'settingsUpdate'])->name('admin.settings.update');
    
   Route::get('/orders/{id}', [App\Http\Controllers\AdminController::class, 'orderShow'])->name('admin.orders.show');
    Route::get('/statistics', [App\Http\Controllers\AdminController::class, 'statistics'])->name('admin.statistics');

    
    });

   
