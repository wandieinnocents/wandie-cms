<?php

namespace App\Services\Payments\Gateways;

use App\Models\Order;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pesapal API 3.0 (https://developer.pesapal.com): mobile money and cards.
 * The customer is sent to Pesapal's payment page and comes back to payments.return;
 * Pesapal also calls payments.ipn when the payment changes. Neither is trusted on its
 * own: the status is always asked from Pesapal (GetTransactionStatus).
 */
class PesapalGateway implements PaymentGateway
{
    private array $credentials = [];

    public function slug(): string
    {
        return 'pesapal';
    }

    public function name(): string
    {
        return 'Pesapal';
    }

    public function checkoutDescription(): string
    {
        return 'Mobile Money, Visa or Mastercard. Pay securely online';
    }

    public function fields(): array
    {
        return [
            'environment' => [
                'label' => 'Environment', 'type' => 'select',
                'options' => ['sandbox' => 'Sandbox (testing)', 'live' => 'Live'],
                'help' => 'Use Sandbox with demo keys to test; switch to Live with your merchant keys.',
            ],
            'consumer_key' => ['label' => 'Consumer Key', 'type' => 'text'],
            'consumer_secret' => ['label' => 'Consumer Secret', 'type' => 'secret'],
            'sandbox_url' => [
                'label' => 'Sandbox API URL', 'type' => 'text',
                'help' => 'Pesapal API address used when Environment is Sandbox (https only).',
            ],
            'live_url' => [
                'label' => 'Live API URL', 'type' => 'text',
                'help' => 'Pesapal API address used when Environment is Live (https only).',
            ],
            'public_url' => [
                'label' => 'Public site URL (for notifications)', 'type' => 'text',
                'help' => 'Optional. Pesapal only sends payment notifications to a public address. Leave blank on the live site; '
                    .'when testing locally, enter a public link to this site (e.g. an ngrok or "herd share" https URL).',
            ],
        ];
    }

    public function setCredentials(array $credentials): void
    {
        $this->credentials = $credentials;
    }

    public function isConfigured(): bool
    {
        return ($this->credentials['consumer_key'] ?? '') !== '' && ($this->credentials['consumer_secret'] ?? '') !== ''
            && $this->baseUrl() !== null;
    }

    public function startPayment(Order $order): string
    {
        $c = config('shop.currency', 'UGX');
        $data = $this->api('post', '/api/Transactions/SubmitOrderRequest', [
            'id' => $order->order_number,
            'currency' => $c,
            'amount' => (float) $order->total,
            'description' => mb_substr('Order '.$order->order_number.' - '.config('app.name'), 0, 100),
            'callback_url' => route('payments.return', $this->slug()),
            'notification_id' => $this->ipnId(),
            'billing_address' => array_filter([
                'email_address' => $order->email,
                'phone_number' => $order->phone,
                'first_name' => $order->first_name,
                'last_name' => $order->last_name,
                'line_1' => $order->address,
                'city' => $order->city,
            ]),
        ]);

        if (empty($data['redirect_url']) || empty($data['order_tracking_id'])) {
            throw new RuntimeException('Pesapal did not return a payment page: '.json_encode($data['error'] ?? $data));
        }

        $order->forceFill([
            'payment_reference' => $data['order_tracking_id'],
            'payment_status' => self::PENDING,
        ])->save();

        return $data['redirect_url'];
    }

    public function checkPayment(Order $order): string
    {
        if (! $order->payment_reference) {
            return $order->payment_status === self::PAID ? self::PAID : self::PENDING;
        }

        $data = $this->api('get', '/api/Transactions/GetTransactionStatus', ['orderTrackingId' => $order->payment_reference]);

        // status_code: 0 invalid, 1 completed, 2 failed, 3 reversed.
        $status = match ((int) ($data['status_code'] ?? -1)) {
            1 => self::PAID,
            2, 3 => self::FAILED,
            default => self::PENDING,
        };
        // A paid order stays paid unless Pesapal reports it reversed.
        if ($order->payment_status === self::PAID && (int) ($data['status_code'] ?? -1) !== 3) {
            $status = self::PAID;
        }

        $order->forceFill([
            'payment_status' => $status,
            'paid_at' => $status === self::PAID ? ($order->paid_at ?? now()) : null,
            'payment_details' => array_filter([
                'provider' => 'Pesapal',
                'status' => $data['payment_status_description'] ?? null,
                'method' => $data['payment_method'] ?? null,
                'confirmation_code' => $data['confirmation_code'] ?? null,
                'account' => $data['payment_account'] ?? null,
                'amount' => $data['amount'] ?? null,
                'currency' => $data['currency'] ?? null,
                'message' => $data['description'] ?? null,
            ], fn ($v) => $v !== null && $v !== ''),
        ])->save();

        return $status;
    }

    public function findOrder(Request $request): ?Order
    {
        $tracking = (string) $request->input('OrderTrackingId', '');
        $reference = (string) $request->input('OrderMerchantReference', '');
        if ($tracking === '' || $reference === '') {
            return null;
        }

        return Order::where('order_number', $reference)->where('payment_reference', $tracking)->first();
    }

    public function notificationReply(Request $request, ?Order $order): Response
    {
        return response()->json([
            'orderNotificationType' => (string) $request->input('OrderNotificationType', 'IPNCHANGE'),
            'orderTrackingId' => (string) $request->input('OrderTrackingId', ''),
            'orderMerchantReference' => (string) $request->input('OrderMerchantReference', ''),
            'status' => $order ? 200 : 500,
        ]);
    }

    /** The IPN id for our notification URL, registered with Pesapal on first use. */
    private function ipnId(): string
    {
        $url = $this->notificationUrl();
        $manager = app(PaymentGatewayManager::class);
        $managed = $manager->managed($this->slug());
        if (($managed['ipn_url'] ?? null) === $url && ! empty($managed['ipn_id'])) {
            return $managed['ipn_id'];
        }

        $data = $this->api('post', '/api/URLSetup/RegisterIPN', ['url' => $url, 'ipn_notification_type' => 'GET']);
        if (empty($data['ipn_id'])) {
            throw new RuntimeException('Pesapal did not register the notification URL: '.json_encode($data['error'] ?? $data));
        }
        $manager->saveManaged($this->slug(), ['ipn_id' => $data['ipn_id'], 'ipn_url' => $url]);

        return $data['ipn_id'];
    }

    /** Our IPN address: on the public site URL from General Settings when one is set, else on this site's own URL. */
    private function notificationUrl(): string
    {
        $public = rtrim(trim((string) ($this->credentials['public_url'] ?? '')), '/');
        if ($public !== '' && filter_var($public, FILTER_VALIDATE_URL)) {
            return $public.route('payments.ipn', $this->slug(), false);
        }

        return route('payments.ipn', $this->slug());
    }

    private function token(): string
    {
        // Tenant-prefixed: the file cache is shared by all tenants.
        $key = app(\App\Services\Tenancy\TenantContext::class)->cacheKey('pesapal_token_').md5($this->baseUrl().'|'.($this->credentials['consumer_key'] ?? ''));

        return Cache::remember($key, now()->addMinutes(4), function () {
            $res = Http::acceptJson()->timeout(30)->post($this->apiUrl('/api/Auth/RequestToken'), [
                'consumer_key' => $this->credentials['consumer_key'] ?? '',
                'consumer_secret' => $this->credentials['consumer_secret'] ?? '',
            ]);
            $token = $res->json('token');
            if (! $res->successful() || ! $token) {
                throw new RuntimeException('Pesapal sign-in failed: '.json_encode($res->json('error') ?? $res->body()));
            }

            return $token;
        });
    }

    private function api(string $method, string $path, array $data): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Pesapal is not configured.');
        }
        $res = Http::acceptJson()->withToken($this->token())->timeout(30)->{$method}($this->apiUrl($path), $data);
        if (! $res->successful()) {
            throw new RuntimeException('Pesapal request '.$path.' failed ('.$res->status().'): '.$res->body());
        }
        $json = $res->json() ?? [];
        if (! empty($json['error']) && ! empty($json['error']['message'] ?? $json['error']['code'] ?? null) && empty($json['redirect_url']) && ! isset($json['status_code'])) {
            throw new RuntimeException('Pesapal request '.$path.' failed: '.json_encode($json['error']));
        }

        return $json;
    }

    /**
     * The API base URL for the chosen environment, from General Settings > Payment Service
     * Providers (sandbox_url / live_url); null when it is missing or not https.
     */
    private function baseUrl(): ?string
    {
        $env = ($this->credentials['environment'] ?? 'sandbox') === 'live' ? 'live' : 'sandbox';
        $url = rtrim(trim((string) ($this->credentials[$env.'_url'] ?? '')), '/');

        // Only HTTPS: the keys and the customer's payment go to this address.
        return filter_var($url, FILTER_VALIDATE_URL) && str_starts_with(strtolower($url), 'https://') ? $url : null;
    }

    private function apiUrl(string $path): string
    {
        $base = $this->baseUrl();
        if ($base === null) {
            $env = ($this->credentials['environment'] ?? 'sandbox') === 'live' ? 'Live' : 'Sandbox';
            throw new RuntimeException('The Pesapal '.$env.' API URL is not set in General Settings > Payment Service Providers.');
        }

        return $base.$path;
    }
}
