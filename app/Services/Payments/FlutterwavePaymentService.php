<?php

namespace App\Services\Payments;

use App\Models\CustomerPayment;
use App\Models\User;
use App\Services\Api\RecordUsers;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use KingFlamez\Rave\Facades\Rave as Flutterwave;

/**
 * Back-office payments collected through Flutterwave (Payments > Make a payment).
 * Shared by the admin screen (PaymentsController) and /api/v1/admin/payments, so
 * both start, record and confirm a payment the same way.
 *
 * payment_status: pending (sent to Flutterwave), paid (confirmed with Flutterwave),
 * failed, or cancelled (the payer gave up on Flutterwave's page).
 * A payment is only marked paid after Flutterwave confirms the transaction, its
 * reference, amount and currency; the callback's query string is never trusted.
 */
class FlutterwavePaymentService
{
    public const PAID = PaymentGateway::PAID;

    public const PENDING = PaymentGateway::PENDING;

    public const FAILED = PaymentGateway::FAILED;

    public const CANCELLED = 'cancelled';

    public const STATUSES = [self::PENDING, self::PAID, self::FAILED, self::CANCELLED];

    public const CURRENCY = 'UGX';

    public const PAYMENT_OPTIONS = 'mobilemoneyuganda';

    private const BASE_URL = 'https://api.flutterwave.com/v3';

    /** Validation rules of a new payment (the admin form and the API). */
    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'amount' => ['required', 'numeric', 'min:1', 'max:999999999'],
            'payment_type' => ['nullable', 'string', 'max:255'],
            'customer_message' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Records the payment and asks Flutterwave for its hosted payment page.
     *
     * @param  array  $data  validated fields of rules()
     * @param  string|null  $returnUrl  where the payer goes after paying (API clients); null = the website
     * @return array{payment: CustomerPayment, payment_url: string|null, message: string|null}
     */
    public function start(array $data, User $user, ?string $returnUrl = null): array
    {
        $reference = Flutterwave::generateReference();
        $request = [
            'payment_options' => self::PAYMENT_OPTIONS,
            'amount' => $data['amount'],
            'email' => $data['email'],
            'tx_ref' => $reference,
            'currency' => self::CURRENCY,
            'redirect_url' => route('callback'),
            'customer' => [
                'email' => $data['email'],
                'name' => $data['name'],
                'phonenumber' => $data['phone'] ?? null,
            ],
            'customizations' => [
                'title' => config('app.name'),
                'description' => 'Payment from '.$data['name'],
            ],
        ];

        try {
            $answer = Flutterwave::initializePayment($request);
        } catch (\Throwable $e) {
            report($e);
            $answer = null;
        }
        $link = ($answer['status'] ?? null) === 'success' ? ($answer['data']['link'] ?? null) : null;

        $payment = new CustomerPayment;
        $payment->customer_full_name = $data['name'];
        $payment->customer_email = $data['email'];
        $payment->customer_phone_number = $data['phone'] ?? null;
        $payment->customer_amount = $data['amount'];
        $payment->currency = self::CURRENCY;
        $payment->payment_options = self::PAYMENT_OPTIONS;
        $payment->transaction_reference = $reference;
        $payment->payment_status = $link ? self::PENDING : self::FAILED;
        $payment->payment_type = $data['payment_type'] ?? null;
        $payment->customer_message = $data['customer_message'] ?? null;
        $payment->return_url = $returnUrl;
        $payment->created_by = $user->id;
        $payment->updated_by = $user->id;
        $payment->save();

        if (! $link) {
            Log::warning('Flutterwave did not start payment '.$reference, ['message' => $answer['message'] ?? null]);
        }

        return ['payment' => $payment, 'payment_url' => $link, 'message' => $link ? null : ($answer['message'] ?? 'Flutterwave could not start the payment.')];
    }

    /**
     * The payer is back from Flutterwave (GET /admin/rave/callback?status=&tx_ref=&transaction_id=).
     * Returns the payment (null when the reference is unknown) and its status now.
     *
     * @return array{payment: CustomerPayment|null, status: string}
     */
    public function handleCallback(Request $request): array
    {
        $reference = (string) $request->query('tx_ref', '');
        $payment = $reference !== '' ? CustomerPayment::where('transaction_reference', $reference)->first() : null;
        $said = (string) $request->query('status');

        if ($said === 'successful' || $said === 'completed') {
            try {
                $transactionId = Flutterwave::getTransactionIDFromCallback();
                $answer = $transactionId ? Flutterwave::verifyTransaction($transactionId) : null;
            } catch (\Throwable $e) {
                report($e);
                $answer = null;
            }
            $confirmed = $this->confirmed($answer, $payment);
            Log::info('Rave callback', ['verified' => $confirmed, 'tx_ref' => $answer['data']['tx_ref'] ?? $reference]);

            if ($payment) {
                $this->record($payment, $confirmed ? self::PAID : self::PENDING, $answer);
            }

            return ['payment' => $payment, 'status' => $confirmed ? self::PAID : self::PENDING];
        }

        $status = $said === 'cancelled' ? self::CANCELLED : self::FAILED;
        if ($payment && $payment->payment_status === self::PENDING) {
            $this->record($payment, $status, null);
        }

        return ['payment' => $payment, 'status' => $payment?->payment_status === self::PAID ? self::PAID : $status];
    }

    /** Asks Flutterwave for the payment's state by its reference and saves it. Returns the status. */
    public function verify(CustomerPayment $payment): string
    {
        if ($payment->payment_status === self::PAID) {
            return self::PAID;
        }

        $answer = Http::withToken((string) config('flutterwave.secretKey'))
            ->acceptJson()
            ->timeout(20)
            ->get(self::BASE_URL.'/transactions/verify_by_reference', ['tx_ref' => $payment->transaction_reference])
            ->json();

        $remote = $answer['data']['status'] ?? null;
        $status = match (true) {
            $this->confirmed($answer, $payment) => self::PAID,
            $remote === 'failed' => self::FAILED,
            default => $payment->payment_status ?: self::PENDING,
        };
        $this->record($payment, $status, $answer);

        return $status;
    }

    /** Where the payer goes after Flutterwave: the payment's return_url with the result, or null for the website. */
    public function afterPaymentUrl(?CustomerPayment $payment, string $status): ?string
    {
        if (! $payment?->return_url) {
            return null;
        }
        $glue = str_contains($payment->return_url, '?') ? '&' : '?';

        return $payment->return_url.$glue.http_build_query(['reference' => $payment->transaction_reference, 'payment' => $status]);
    }

    /** The payment as the API shows it. */
    public function present(CustomerPayment $payment): array
    {
        return [
            'id' => $payment->id,
            'reference' => $payment->transaction_reference,
            'transaction_id' => $payment->transaction_id,
            'status' => $payment->payment_status,
            'amount' => $payment->customer_amount,
            'currency' => $payment->currency,
            'payment_options' => $payment->payment_options,
            'payment_type' => $payment->payment_type,
            'customer' => [
                'name' => $payment->customer_full_name,
                'email' => $payment->customer_email,
                'phone' => $payment->customer_phone_number,
            ],
            'message' => $payment->customer_message,
            'return_url' => $payment->return_url,
            'verified_at' => $payment->verified_at?->toIso8601String(),
            'created_by' => RecordUsers::present($payment->created_by),
            'updated_by' => RecordUsers::present($payment->updated_by),
            'created_at' => $payment->created_at?->toIso8601String(),
            'updated_at' => $payment->updated_at?->toIso8601String(),
        ];
    }

    /** Flutterwave says the transaction succeeded, for this reference, the full amount and our currency. */
    private function confirmed(?array $answer, ?CustomerPayment $payment): bool
    {
        $data = $answer['data'] ?? [];
        if (($answer['status'] ?? null) !== 'success' || ($data['status'] ?? null) !== 'successful') {
            return false;
        }
        if (! $payment) {
            return true; // Unknown reference (e.g. an old payment): only the message to the payer depends on it.
        }

        return ($data['tx_ref'] ?? null) === $payment->transaction_reference
            && strtoupper((string) ($data['currency'] ?? '')) === strtoupper((string) $payment->currency)
            && (float) ($data['amount'] ?? 0) >= (float) $payment->customer_amount;
    }

    private function record(CustomerPayment $payment, string $status, ?array $answer): void
    {
        if ($payment->payment_status === self::PAID) {
            return; // A confirmed payment never goes back.
        }
        $payment->payment_status = $status;
        if ($status === self::PAID) {
            $payment->transaction_id = isset($answer['data']['id']) ? (string) $answer['data']['id'] : $payment->transaction_id;
            $payment->verified_at = $payment->verified_at ?? now();
        }
        $payment->save();
    }
}
