<?php

use App\Http\Controllers\FrontEnd\HomeController;
use App\Http\Controllers\FrontEnd\PaymentController;
use Illuminate\Support\Facades\Route;

/*
| Public addresses of a client site. The website itself is a separate front-end that
| reads the API (routes/api.php), so only a placeholder page and the online payment
| addresses live here. Views are in resources/views/site.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Online payments (Pesapal, ...), also for orders placed through the API: return from the
// payment page, provider notifications (IPN), and paying again.
Route::get('/payments/{gateway}/return', [PaymentController::class, 'return'])->where('gateway', '[a-z0-9_\-]+')->name('payments.return');
Route::match(['get', 'post'], '/payments/{gateway}/ipn', [PaymentController::class, 'notify'])->where('gateway', '[a-z0-9_\-]+')->middleware('throttle:60,1')->name('payments.ipn');
Route::get('/payments/pay/{order}', [PaymentController::class, 'pay'])->name('payments.pay');
Route::get('/payments/retry/{order}', [PaymentController::class, 'retry'])->middleware(['signed', 'throttle:10,1'])->name('payments.retry');

// Where customers land after paying when the order has no return_url.
Route::get('/thank-you', [HomeController::class, 'thankYou'])->name('thank-you');
