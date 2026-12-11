<?php

namespace App\Http\Controllers\Api\V1\Admin\Sales;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Models\CustomerPayment;
use App\Services\Admin\AdminRecordService;
use App\Services\Admin\Sales\CustomerPaymentRecordService;
use App\Services\Api\ApiResponse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Flutterwave payments (logic in CustomerPaymentRecordService / FlutterwavePaymentService):
 *   GET  /api/v1/admin/payments               list (?filter[status]=pending|paid|failed|cancelled, ?search=)
 *   GET  /api/v1/admin/payments/{id}          one payment
 *   POST /api/v1/admin/payments               start a payment: answers the payment and `payment_url`
 *   POST /api/v1/admin/payments/{id}/verify   ask Flutterwave for the payment's state again
 *
 * Send the payer to `payment_url`. Afterwards Flutterwave brings them back to the site,
 * which confirms the payment and, when `return_url` was given, sends them on to
 * return_url?reference=<reference>&payment=paid|pending|failed|cancelled.
 */
class PaymentController extends AdminApiController
{
    protected string $service = CustomerPaymentRecordService::class;

    public function store(Request $request): JsonResponse
    {
        /** @var CustomerPaymentRecordService $service */
        $service = $this->service();
        $service->authorize($request->user(), 'create');
        $started = $service->start($request, $request->user());

        if (! $started['payment_url']) {
            return ApiResponse::error('Flutterwave could not start the payment: '.$started['message'], 502, [
                'payment' => $service->present($started['payment']),
            ]);
        }

        return ApiResponse::success([
            'payment' => $service->present($started['payment']),
            'payment_url' => $started['payment_url'],
            'redirect' => $started['payment_url'],
        ], 'Payment started.', 201);
    }

    public function verify(Request $request, string $id): JsonResponse
    {
        /** @var CustomerPaymentRecordService $service */
        $service = $this->service();
        $service->authorize($request->user(), 'verify');
        /** @var CustomerPayment $payment */
        $payment = $service->find($id);

        try {
            $status = $service->verify($payment);
        } catch (\Throwable $e) {
            report($e);

            return ApiResponse::error('Flutterwave could not be reached. Try again later.', 502);
        }

        return ApiResponse::success($service->present($payment->refresh()), 'Payment status: '.$status.'.');
    }

    protected function present(Request $request, Model $record, AdminRecordService $service): array
    {
        /** @var CustomerPaymentRecordService $service */
        return $service->present($record);
    }
}
