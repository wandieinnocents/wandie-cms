<?php

namespace App\Http\Controllers\BackEnd\Payments;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use KingFlamez\Rave\Facades\Rave as Flutterwave;

class PaymentsController extends Controller
{
    public function create()
    {
        return view('backend.pages_backend.payments.create');
    }

    public function store(Request $request)
    {

        // dd($request->all());
        // This generates a payment reference
        $reference = Flutterwave::generateReference();

        // Enter the details of the payment
        $data = [
            // 'payment_options' => 'card,banktransfer,mobilemoney',
            'payment_options' => 'mobilemoneyuganda',
            'amount' => $request->input('amount'),
            'email' => request()->email,
            'tx_ref' => $reference,
            'currency' => 'UGX',
            'redirect_url' => route('callback'),
            'customer' => [

                'email' => request()->email,
                'name' => request()->name,
            ],

            'customizations' => [
                'title' => 'Business Monitor',
                'description' => 'Making payment from '.request()->first_name.' '.request()->first_name.' to '.'Business Monitor',
            ],
        ];

        // save payment to flutterwave server
        $payment = Flutterwave::initializePayment($data);
        // dd($payment);

        // store data to local db
        $customer_payment = new CustomerPayment;
        $customer_payment->customer_full_name = $request->input('name');
        $customer_payment->customer_phone_number = $request->input('customer_phone_number');
        $customer_payment->customer_email = $request->input('email');
        $customer_payment->customer_amount = $request->input('amount');
        $customer_payment->currency = $data['currency'];
        $customer_payment->payment_options = $data['payment_options'];
        $customer_payment->transaction_reference = $reference;
        $customer_payment->transaction_reference = $reference;
        $customer_payment->customer_phone_number = $request->input('phone');
        $customer_payment->payment_status = $payment['status'];
        $customer_payment->payment_type = $request->input('payment_type');
        $customer_payment->customer_message = $request->input('customer_message');
        $customer_payment->created_by = Auth::user()->id;
        $customer_payment->updated_by = Auth::user()->id;
        $customer_payment->save();

        // dd($customer_payment);

        if ($payment['status'] !== 'success') {
            // notify something went wrong
            return;
        }

        return redirect($payment['data']['link']);
    }

    /**
     * Flutterwave sends the payer back here (public route). Never trust the query
     * string: the transaction is verified with Flutterwave before anything is shown.
     */
    public function callback()
    {
        $status = (string) request('status');

        if ($status === 'successful') {
            try {
                $data = Flutterwave::verifyTransaction(Flutterwave::getTransactionIDFromCallback());
            } catch (\Throwable $e) {
                report($e);
                $data = null;
            }

            $verified = ($data['status'] ?? null) === 'success' && ($data['data']['status'] ?? null) === 'successful';
            Log::info('Rave callback', ['verified' => $verified, 'tx_ref' => $data['data']['tx_ref'] ?? null]);

            return redirect('/')->with($verified ? 'success' : 'error', $verified
                ? 'Thank you, your payment was received.'
                : 'We could not confirm your payment. Please contact us.');
        }

        return redirect('/')->with('error', $status === 'cancelled' ? 'The payment was cancelled.' : 'The payment did not go through.');
    }
}
