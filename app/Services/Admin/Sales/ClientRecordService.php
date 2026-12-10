<?php

namespace App\Services\Admin\Sales;

use App\Models\Client;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Clients\ClientService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Clients (individuals and organisations). */
class ClientRecordService extends AdminRecordService
{
    protected string $key = 'clients';

    protected string $model = Client::class;

    protected string $permission = 'client';

    protected array $filters = ['status' => 'client_status', 'type' => 'client_type'];

    protected array $search = ['first_name', 'last_name', 'organization', 'phone', 'email', 'client_code'];

    protected array $sortable = ['id', 'first_name', 'organization', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ClientService::class)->create($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ClientService::class)->update($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ClientService::class)->delete($record->getKey());
    }
}
