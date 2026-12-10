<?php

namespace App\Services\Payments\Contracts;

use App\Models\Order;

/**
 * An online payment service provider (Pesapal, ...). To add one: implement this, list it in
 * config/payment_gateways.php under its slug, and add a Payment Method with the same slug.
 * Its credentials then appear in General Settings > Payment Service Providers, and the
 * method shows at checkout once the provider is enabled and configured.
 */
interface PaymentGateway
{
    public const PAID = 'paid';
    public const FAILED = 'failed';
    public const PENDING = 'pending';

    /** The slug, the same as the Payment Method's slug. */
    public function slug(): string;

    /** Name shown in General Settings. */
    public function name(): string;

    /** Short line shown under the method at checkout. */
    public function checkoutDescription(): string;

    /**
     * Credential fields: key => ['label' => .., 'type' => text|secret|select, 'options' => [value => label], 'help' => ..].
     * "secret" values are stored encrypted and never shown again.
     */
    public function fields(): array;

    /** Fills in the saved credentials (decrypted). */
    public function setCredentials(array $credentials): void;

    /** All required credentials are filled in. */
    public function isConfigured(): bool;

    /**
     * Starts a payment for the order and returns the provider's payment page URL.
     * Saves the provider's reference on the order. Throws on failure.
     */
    public function startPayment(Order $order): string;

    /** Asks the provider for the order's payment state and saves it: paid, failed or pending. */
    public function checkPayment(Order $order): string;

    /** Finds the order a return or notification request is about, or null. */
    public function findOrder(\Illuminate\Http\Request $request): ?Order;

    /** The reply the provider expects to a payment notification (IPN). */
    public function notificationReply(\Illuminate\Http\Request $request, ?Order $order): \Symfony\Component\HttpFoundation\Response;
}
