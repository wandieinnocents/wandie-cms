<?php

namespace App\Http\Controllers\BackEnd\PriceTypes;
use App\Models\PriceType;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\PriceTypes\PriceTypeService;

class PriceTypeController extends Controller
{
    protected $priceTypeService;
    public function __construct(PriceTypeService $priceTypeService)
    {
        $this->priceTypeService = $priceTypeService;
    }

    public function index()
    {
        $price_types = $this->priceTypeService->get_all_price_types();
        return view('backend.pages_backend.price_types.index', compact('price_types'));
    }

    public function create()
    {
        return view('backend.pages_backend.price_types.create');
    }

    public function store(Request $request)
    {
        $price_type = $this->priceTypeService->create_price_type($request);
        return redirect()->route('price_types.index')->with('messagesave', 'Price Type created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $price_type = PriceType::findOrFail($id);
        return view('backend.pages_backend.price_types.edit', compact('price_type'));
    }

    public function update(Request $request, $id)
    {
        $price_type = $this->priceTypeService->edit_price_type($request, $id);
        return redirect()->route('price_types.index')->with('messageupdate', 'Price Type updated successfully!');
    }

    public function destroy($id)
    {
        $price_type = $this->priceTypeService->delete_price_type($id);
        return redirect()->route('price_types.index')->with('messagedelete', 'Price Type deleted successfully!');
    }
}
