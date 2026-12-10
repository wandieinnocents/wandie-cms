<?php

namespace App\Http\Controllers\BackEnd\Orders;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontEnd\ShopController;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Quotation requests sent from the website quote form: list, details, status and notes. */
class QuotationController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(is_module_active(ShopController::QUOTATIONS_MODULE), 403);

            return $next($request);
        });
        $this->middleware('permission:quotation-list', ['only' => ['index']]);
        $this->middleware('permission:quotation-show', ['only' => ['show']]);
        $this->middleware('permission:quotation-edit', ['only' => ['update']]);
        $this->middleware('permission:quotation-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $status = (string) $request->input('status');

        $records = Quotation::query()
            ->when(array_key_exists($status, Quotation::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($inner) => $inner
                ->where('quotation_number', 'like', '%'.$search.'%')
                ->orWhere('name', 'like', '%'.$search.'%')
                ->orWhere('company', 'like', '%'.$search.'%')
                ->orWhere('phone', 'like', '%'.$search.'%')
                ->orWhere('email', 'like', '%'.$search.'%')
                ->orWhere('request_type', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = Quotation::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('backend.pages_backend.quotations.index', compact('records', 'search', 'status', 'counts'));
    }

    public function show(Quotation $quotation)
    {
        $quotation->load('updatedBy');

        return view('backend.pages_backend.quotations.show', compact('quotation'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Quotation::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $quotation->fill($data);
        $quotation->updated_by = Auth::id();
        $quotation->save();

        return redirect()->route('quotations.show', $quotation)->with('messageupdate', 'Quotation '.$quotation->quotation_number.' updated.');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->updated_by = Auth::id();
        $quotation->save();
        $quotation->delete();

        return redirect()->route('quotations.index')->with('messagedelete', 'Quotation '.$quotation->quotation_number.' moved to trash.');
    }
}
