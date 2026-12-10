<?php

namespace App\Http\Controllers\BackEnd\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use KingFlamez\Rave\Facades\Rave as Flutterwave;
use App\Models\CustomerPayment;
use Illuminate\Support\Facades\Auth;




class PaymentsController extends Controller
{

    public function create()
    {
        return view('backend.pages_backend.payments.create');
    }
    public function store(Request $request)
    {

        // dd($request->all());
        //This generates a payment reference
        $reference = Flutterwave::generateReference();

        // Enter the details of the payment
        $data = [
            // 'payment_options' => 'card,banktransfer,mobilemoney',
            'payment_options' => 'mobilemoneyuganda',
            'amount' => $request->input('amount'),
            'email' => request()->email,
            'tx_ref' => $reference,
            'currency' => "UGX",
            'redirect_url' => route('callback'),
            'customer' => [

                'email' => request()->email,
                "name" => request()->name
            ],

            "customizations" => [
                "title" => 'Business Monitor',
                "description" => "Making payment from " . request()->first_name . " " .  request()->first_name . " to " . "Business Monitor"
            ]
        ];

        // save payment to flutterwave server
        $payment = Flutterwave::initializePayment($data);
        // dd($payment);

        // store data to local db
        $customer_payment = new CustomerPayment();
        $customer_payment->customer_full_name = $request->input('name');
        $customer_payment->customer_phone_number = $request->input('customer_phone_number');
        $customer_payment->customer_email = $request->input('email');
        $customer_payment->customer_amount = $request->input('amount');
        $customer_payment->currency = $data['currency'];
        $customer_payment->payment_options = $data['payment_options'];
        $customer_payment->transaction_reference = $reference;
        $customer_payment->transaction_reference = $reference;
        $customer_payment->customer_phone_number = $request->input('phone');
        $customer_payment->payment_status =  $payment['status'];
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


    public function callback()
    {

        $status = request()->status;

        //if payment is successful
        if ($status ==  'successful') {

            $transactionID = Flutterwave::getTransactionIDFromCallback();
            $data = Flutterwave::verifyTransaction($transactionID);

            dd($data);
        } elseif ($status ==  'cancelled') {
            //Put desired action/code after transaction has been cancelled here
        } else {
            //Put desired action/code after transaction has failed here
        }
        // Get the transaction from your DB using the transaction reference (txref)
        // Check if you have previously given value for the transaction. If you have, redirect to your successpage else, continue
        // Confirm that the currency on your db transaction is equal to the returned currency
        // Confirm that the db transaction amount is equal to the returned amount
        // Update the db transaction record (including parameters that didn't exist before the transaction is completed. for audit purpose)
        // Give value for the transaction
        // Update the transaction to note that you have given value for the transaction
        // You can also redirect to your success page from here

    }
}
