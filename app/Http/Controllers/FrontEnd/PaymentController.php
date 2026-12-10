<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Online payments (Pesapal, ...): the customer's return from the provider's payment page,
 * the provider's payment notifications, and trying a failed payment again. The payment
 * state is always asked from the provider, never taken from the request.
 */
class PaymentController extends Controller
{
    /** Session key holding, per order number, the provider's payment page for this visitor. */
    private const SESSION_KEY = 'payment_pages';

    public function __construct(private PaymentGatewayManager $gateways)
    {
    }

    /**
     * Keeps the provider's payment page address for this visitor and returns our payment page,
     * which shows the provider's page inside the website (menu, footer) instead of leaving it.
     */
    public static function paymentPage(Order $order, string $providerUrl): string
    {
        session()->put(self::SESSION_KEY.'.'.$order->order_number, $providerUrl);

        return route('payments.pay', $order->order_number);
    }

    /** Our payment page: the provider's payment form inside the website's layout. */
    public function pay(string $orderNumber)
    {
        $providerUrl = session(self::SESSION_KEY.'.'.$orderNumber);
        $order = $providerUrl ? Order::where('order_number', $orderNumber)->first() : null;
        if (! $order) {
            // Another visitor, an old link or an expired session: nothing to pay here.
            return redirect()->route('thank-you', ['payment' => PaymentGateway::PENDING]);
        }
        if ($order->payment_status === PaymentGateway::PAID) {
            session()->forget(self::SESSION_KEY.'.'.$orderNumber);

            return redirect()->route('thank-you', ['payment' => PaymentGateway::PAID, 'order' => $order->order_number]);
        }

        return view('frontend.pages_frontend.payment', [
            'order' => $order,
            'providerUrl' => $providerUrl,
            'providerName' => $this->gateways->find($order->payment_method)?->name() ?? 'our payment partner',
        ]);
    }

    /** The customer comes back from the provider: check the payment, then show the thank-you page. */
    public function return(Request $request, string $gateway)
    {
        $provider = $this->provider($gateway);
        $order = $provider->findOrder($request);
        if (! $order) {
            return $this->leaveFrame(route('thank-you', ['payment' => PaymentGateway::PENDING]));
        }

        try {
            $status = $provider->checkPayment($order);
        } catch (\Throwable $e) {
            Log::error($provider->name().' status check failed for order '.$order->order_number.': '.$e->getMessage());
            $status = PaymentGateway::PENDING;
        }
        if ($status === PaymentGateway::PAID) {
            session()->forget(self::SESSION_KEY.'.'.$order->order_number);
        }

        return $this->leaveFrame(route('thank-you', ['payment' => $status, 'order' => $order->order_number]));
    }

    /**
     * The provider sends the customer back inside the frame on our payment page: load the
     * next page in the whole window, not inside the frame.
     */
    private function leaveFrame(string $url)
    {
        return response()->view('frontend.pages_frontend.payment-return', ['url' => $url]);
    }

    /** The provider tells us a payment changed (IPN). */
    public function notify(Request $request, string $gateway)
    {
        $provider = $this->provider($gateway);
        $order = $provider->findOrder($request);
        if ($order) {
            try {
                $provider->checkPayment($order);
            } catch (\Throwable $e) {
                Log::error($provider->name().' notification check failed for order '.$order->order_number.': '.$e->getMessage());
                $order = null;
            }
        }

        return $provider->notificationReply($request, $order);
    }

    /** Starts a new online payment for an order that is not paid yet (signed link from the thank-you page). */
    public function retry(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $provider = $this->gateways->find($order->payment_method);
        abort_unless($provider, 404);

        if ($order->payment_status === PaymentGateway::PAID) {
            return redirect()->route('thank-you', ['payment' => PaymentGateway::PAID, 'order' => $order->order_number]);
        }
        abort_if($order->status === 'cancelled' || ! $this->gateways->availableAtCheckout($order->payment_method), 410, 'This order can no longer be paid online. Please contact us.');

        try {
            return redirect(self::paymentPage($order, $provider->startPayment($order)));
        } catch (\Throwable $e) {
            Log::error('Retrying '.$provider->name().' payment failed for order '.$order->order_number.': '.$e->getMessage());

            return redirect()->route('thank-you', ['payment' => PaymentGateway::FAILED, 'order' => $order->order_number]);
        }
    }

    private function provider(string $slug): PaymentGateway
    {
        $provider = $this->gateways->find($slug);
        abort_unless($provider && $provider->isConfigured(), 404);

        return $provider;
    }
}
