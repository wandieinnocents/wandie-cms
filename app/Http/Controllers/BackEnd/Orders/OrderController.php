<?php

namespace App\Http\Controllers\BackEnd\Orders;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontEnd\ShopController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Orders placed through the website checkout: list, details, status and notes. */
class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(is_module_active(ShopController::ORDERS_MODULE), 403);

            return $next($request);
        });
        $this->middleware('permission:order-list', ['only' => ['index']]);
        $this->middleware('permission:order-show', ['only' => ['show']]);
        $this->middleware('permission:order-edit', ['only' => ['update']]);
        $this->middleware('permission:order-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $status = (string) $request->input('status');

        $records = Order::query()
            ->withCount('items')
            ->when(array_key_exists($status, Order::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($inner) => $inner
                ->where('order_number', 'like', '%'.$search.'%')
                ->orWhere('first_name', 'like', '%'.$search.'%')
                ->orWhere('last_name', 'like', '%'.$search.'%')
                ->orWhere('phone', 'like', '%'.$search.'%')
                ->orWhere('email', 'like', '%'.$search.'%')
                ->orWhere('company', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('backend.pages_backend.orders.index', compact('records', 'search', 'status', 'counts'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'updatedBy']);

        return view('backend.pages_backend.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $order->fill($data);
        $order->updated_by = Auth::id();
        $order->save();

        return redirect()->route('orders.show', $order)->with('messageupdate', 'Order '.$order->order_number.' updated.');
    }

    public function destroy(Order $order)
    {
        $order->updated_by = Auth::id();
        $order->save();
        $order->delete();

        return redirect()->route('orders.index')->with('messagedelete', 'Order '.$order->order_number.' moved to trash.');
    }
}
