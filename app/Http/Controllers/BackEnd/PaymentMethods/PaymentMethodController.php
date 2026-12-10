<?php

namespace App\Http\Controllers\BackEnd\PaymentMethods;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Services\Users\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected UserService $userService
    ) {
        $this->requirePermissions([
            'payment-method-list' => ['index'],
            'payment-method-create' => ['create', 'store', 'storeAjax'],
            'payment-method-show' => ['show'],
            'payment-method-edit' => ['edit', 'update'],
            'payment-method-delete' => ['destroy'],
        ]);

    }

    /**
     * Display  a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $payment_methods = PaymentMethod::all();
        $users = $this->userService->pluckUserFullName();

        return view('backend.pages_backend.payment_methods.index', compact('payment_methods', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.payment_methods.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->validateMethod($request);

        $payment_method = new PaymentMethod;
        $payment_method->name = $request->name;
        $payment_method->slug = $this->slugFor($request);
        $payment_method->status = $request->status;
        $payment_method->created_by = auth()->id();
        $payment_method->updated_by = auth()->id();
        $payment_method->save();

        return redirect()->route('payment_methods.index')->with('messagesave', 'Payment method created successfully');
    }

    /**
     * Store a payment method via the quick-add modal and return it as JSON so
     * the caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $this->validateMethod($request);

        $payment_method = new PaymentMethod;
        $payment_method->name = $request->name;
        $payment_method->slug = $this->slugFor($request);
        $payment_method->status = $request->status ?: 1;
        $payment_method->created_by = auth()->id();
        $payment_method->updated_by = auth()->id();
        $payment_method->save();

        return response()->json([
            'success' => true,
            'payment_method' => [
                'id' => $payment_method->id,
                'name' => $payment_method->name,
            ],
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $payment_method = PaymentMethod::find($id);

        return view('backend.pages_backend.payment_methods.edit', compact('payment_method'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $payment_method = PaymentMethod::findOrFail($id);
        $this->validateMethod($request, $payment_method->id);

        $payment_method->name = $request->name;
        $payment_method->slug = $this->slugFor($request, $payment_method);
        $payment_method->status = $request->status;
        $payment_method->created_by = $request->created_by;
        $payment_method->updated_by = auth()->id();
        $payment_method->save();

        return redirect()->route('payment_methods.index')->with('messageupdate', 'Payment method updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $payment_method = PaymentMethod::find($id);
        $payment_method->delete();

        return redirect()->route('payment_methods.index')->with('messagedelete', 'Payment method deleted successfully');
    }

    /** The slug is optional: left empty, it is made from the name (and kept once set). */
    private function validateMethod(Request $request, ?int $ignoreId = null): void
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['nullable', 'alpha_dash', 'max:100', Rule::unique('payment_methods', 'slug')->ignore($ignoreId)],
        ], [
            'slug.alpha_dash' => 'The slug may only contain letters, numbers, dashes and underscores.',
        ]);
    }

    private function slugFor(Request $request, ?PaymentMethod $method = null): string
    {
        if ($request->filled('slug')) {
            return strtolower($request->slug);
        }

        return $method && $method->slug ? $method->slug : PaymentMethod::uniqueSlug($request->name, $method?->id);
    }
}
