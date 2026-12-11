<?php

namespace App\Services\Admin\Sales;

use App\Models\CustomerPayment;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Payments\FlutterwavePaymentService;
use App\Services\Website\Shop\OrderService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Payments collected through Flutterwave (/api/v1/admin/payments). Creating one
 * starts the payment with Flutterwave (FlutterwavePaymentService, shared with the
 * admin screen); payments are never edited or deleted, only checked again.
 * Like the admin screen, only Super Admins and Admins may use it.
 */
class CustomerPaymentRecordService extends AdminRecordService
{
    public const ROLES = ['Super Admin', 'Admin'];

    protected string $key = 'payments';

    protected string $model = CustomerPayment::class;

    protected string $permission = 'payment';

    protected array $actions = ['create'];

    protected array $filters = ['status' => 'payment_status', 'type' => 'payment_type', 'created_by' => 'created_by'];

    protected array $search = ['customer_full_name', 'customer_email', 'customer_phone_number', 'transaction_reference'];

    protected array $sortable = ['id', 'created_at', 'customer_amount'];

    public function __construct(private FlutterwavePaymentService $payments) {}

    /** Module on, token ability ("payments:read|write" or "admin:read|write") and the Super Admin or Admin role. */
    public function authorize(User $user, string $action): void
    {
        $write = ! in_array($action, ['list', 'show'], true);
        abort_if($write && ! in_array($action, ['create', 'verify'], true), 405, 'This action is not available in the API.');

        $ability = $write ? 'write' : 'read';
        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || $token->can($this->key.':'.$ability) || $token->can('admin:'.$ability);
        abort_unless($abilityOk, 403, 'This token may not '.$ability.' '.$this->key.'.');
        abort_unless($user->hasAnyRole(self::ROLES), 403, 'Only a Super Admin or an Admin may use payments.');
    }

    public function describe(): array
    {
        return array_merge(parent::describe(), ['actions' => ['list', 'show', 'create', 'verify']]);
    }

    protected function rules(?Model $record): array
    {
        return FlutterwavePaymentService::rules() + [
            'return_url' => ['nullable', 'string', 'max:500', 'url'],
        ];
    }

    /** ?filter[status]= is one of pending, paid, failed, cancelled. */
    protected function validate(Request $request, ?Model $record): array
    {
        $data = parent::validate($request, $record);
        if (! empty($data['return_url']) && ! app(OrderService::class)->allowedReturnUrl($data['return_url'])) {
            throw ValidationException::withMessages(['return_url' => 'The return URL must be on this site\'s front-end (frontend_url) or one of its domains.']);
        }

        return $data;
    }

    /**
     * Starts the payment with Flutterwave. The record is saved even when Flutterwave
     * refuses (status "failed"), so every attempt is visible.
     *
     * @return array{payment: CustomerPayment, payment_url: string|null, message: string|null}
     */
    public function start(Request $request, User $user): array
    {
        $data = $this->validate($request, null);

        return $this->payments->start($data, $user, $data['return_url'] ?? null);
    }

    /** The generic create (and the Postman field list) goes through start(). */
    public function store(Request $request, User $user): Model
    {
        return $this->start($request, $user)['payment'];
    }

    public function verify(CustomerPayment $payment): string
    {
        return $this->payments->verify($payment);
    }

    public function present(CustomerPayment $payment): array
    {
        return $this->payments->present($payment);
    }

    protected function filter(Builder $query, string $name, string $value): void
    {
        if ($name === 'status') {
            abort_unless(in_array($value, FlutterwavePaymentService::STATUSES, true), 422, 'status must be one of: '.implode(', ', FlutterwavePaymentService::STATUSES).'.');
        }
        parent::filter($query, $name, $value);
    }
}
