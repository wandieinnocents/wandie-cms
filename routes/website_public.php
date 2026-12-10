<?php

use App\Http\Controllers\FrontEnd\ShopController;
use Illuminate\Support\Facades\Route;

/*
| Public website (BuildMax template). Views are in resources/views/frontend/pages_frontend
| and share layouts_frontend/master_frontend. The home page route is in routes/web.php.
| The template's scripts reach these pages through bmUrl('<page>'), set up in the layout.
*/

Route::view('/about', 'frontend.pages_frontend.about')->name('about');
Route::view('/services', 'frontend.pages_frontend.services')->name('services');
Route::view('/shop', 'frontend.pages_frontend.shop')->name('shop');
Route::view('/product', 'frontend.pages_frontend.product')->name('product');
Route::view('/deals', 'frontend.pages_frontend.deals')->name('deals');
// Projects: a card per project, each with a details page and photo gallery (Website Content > Projects).
Route::get('/projects', [\App\Http\Controllers\FrontEnd\ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{slug}', [\App\Http\Controllers\FrontEnd\ProjectController::class, 'show'])->where('slug', '[A-Za-z0-9\-_]+')->name('project.show');
// Photo Gallery: the admin's Photo Gallery albums, on a page of its own.
Route::view('/gallery', 'frontend.pages_frontend.gallery')->name('gallery');
Route::view('/contact', 'frontend.pages_frontend.contact')->name('contact');
// Blog: tips, material guides and news (Website Content > Blogs).
Route::get('/blog', [\App\Http\Controllers\FrontEnd\BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [\App\Http\Controllers\FrontEnd\BlogController::class, 'show'])->where('slug', '[A-Za-z0-9\-_]+')->name('blog.show');
Route::view('/cart', 'frontend.pages_frontend.cart')->name('cart');
Route::view('/checkout', 'frontend.pages_frontend.checkout')->name('checkout');
Route::view('/quote', 'frontend.pages_frontend.quote')->name('quote');
Route::view('/thank-you', 'frontend.pages_frontend.thank-you')->name('thank-you');

// Old .html addresses from the static template keep working (the #part of a link is kept by the browser).
Route::get('/{page}.html', function (string $page) {
    return redirect()->route($page === 'index' ? 'home' : $page, [], 301);
})->where('page', 'index|about|services|shop|product|deals|projects|gallery|cart|checkout|quote|thank-you');

// Checkout and quote form, sent as JSON by the template's app.js. Prices are worked out again on the server.
Route::post('/shop/orders', [ShopController::class, 'placeOrder'])->middleware('throttle:10,1')->name('shop.orders.store');
Route::post('/shop/quotations', [ShopController::class, 'requestQuote'])->middleware('throttle:10,1')->name('shop.quotations.store');

// Online payments (Pesapal, ...): return from the payment page, provider notifications (IPN), and paying again.
Route::get('/payments/{gateway}/return', [\App\Http\Controllers\FrontEnd\PaymentController::class, 'return'])->where('gateway', '[a-z0-9_\-]+')->name('payments.return');
Route::match(['get', 'post'], '/payments/{gateway}/ipn', [\App\Http\Controllers\FrontEnd\PaymentController::class, 'notify'])->where('gateway', '[a-z0-9_\-]+')->middleware('throttle:60,1')->name('payments.ipn');
Route::get('/payments/pay/{order}', [\App\Http\Controllers\FrontEnd\PaymentController::class, 'pay'])->name('payments.pay');
Route::get('/payments/retry/{order}', [\App\Http\Controllers\FrontEnd\PaymentController::class, 'retry'])->middleware(['signed', 'throttle:10,1'])->name('payments.retry');

// Contact form: saved as a Contact Inquiry (Engagement > Contact Inquiries).
Route::post('/contact', [\App\Http\Controllers\FrontEnd\ContactController::class, 'store'])->middleware('throttle:6,1')->name('contact.store');
