<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class StoresController extends Controller
{
    use RequiresPermissions;

    public function __construct()
    {
        $this->requirePermissions([
            'view-stock-sheets|view-stock-movements|view-stock-valuation|view-stock-by-branch' => ['index'],
        ]);
    }

    /**
     * Display the stores dashboard.
     *
     * @return Response
     */
    public function index()
    {
        return view('backend.pages_backend.stores.index');
    }
}
