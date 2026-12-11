<?php

namespace App\Http\Controllers\BackEnd\Payments;

use App\Http\Controllers\Controller;
use App\Services\Payments\FlutterwavePaymentService;
use Illuminate\Http\Request;

/**
 * Payments > Make a payment (Flutterwave). The logic is in FlutterwavePaymentService,
 * shared with /api/v1/admin/payments.
 */
class PaymentsController extends Controller
{
    public function __construct(private FlutterwavePaymentService $payments) {}

    public function create()
    {
        return view('backend.pages_backend.payments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(FlutterwavePaymentService::rules());
        $started = $this->payments->start($data, $request->user());

        if (! $started['payment_url']) {
            return back()->withInput()->with('error', 'The payment could not be started: '.$started['message']);
        }

        return redirect()->away($started['payment_url']);
    }

    /**
     * Flutterwave sends the payer back here (public route). Never trust the query
     * string: the transaction is verified with Flutterwave before anything is shown.
     * Payments started through the API with a return_url go back to that address.
     */
    public function callback(Request $request)
    {
        ['payment' => $payment, 'status' => $status] = $this->payments->handleCallback($request);

        if ($url = $this->payments->afterPaymentUrl($payment, $status)) {
            return redirect()->away($url);
        }

        return match ($status) {
            FlutterwavePaymentService::PAID => redirect('/')->with('success', 'Thank you, your payment was received.'),
            FlutterwavePaymentService::PENDING => redirect('/')->with('error', 'We could not confirm your payment. Please contact us.'),
            FlutterwavePaymentService::CANCELLED => redirect('/')->with('error', 'The payment was cancelled.'),
            default => redirect('/')->with('error', 'The payment did not go through.'),
        };
    }
}
