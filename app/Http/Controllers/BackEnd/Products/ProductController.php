<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Country;
use App\Models\GeneralSetting;
use App\Models\ParentProductCategory;
use App\Models\PriceType;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Size;
use App\Models\Supplier;
use App\Models\Unit;
use App\Services\Products\ProductCsvImportService;
use App\Services\Products\ProductService;
use App\Services\Users\UserService;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    use RequiresPermissions;

    protected $productService;

    public function __construct(
        ProductService $productService,
        protected UserService $userService

    ) {
        $this->requirePermissions([
            'product-list' => ['index', 'search_products'],
            'product-create' => ['create', 'store', 'downloadImportTemplate', 'downloadCollarImportCsv', 'importCsv'],
            'product-show' => ['show'],
            'product-edit' => ['edit', 'update', 'delete_product_photo'],
            'product-delete' => ['destroy', 'force_delete_product'],
            'view-inactive-products' => ['inactive_products'],
            'restore-inactive-products' => ['restore_inactive_product'],
            'view-running-out-of-stock-products' => ['running_out_of_stock', 'print_running_out_of_stock'],
            'view-out-of-stock-products' => ['out_of_stock', 'print_out_of_stock'],
        ]);

        $this->productService = $productService;
        //  $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index','show']]);
        //  $this->middleware('permission:product-create', ['only' => ['create','store']]);
        //  $this->middleware('permission:product-edit', ['only' => ['edit','update']]);
        //  $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->with(/* 'branch', */ 'supplier', 'brand', 'unit', 'parent_product_category', 'product_category', 'product_variants.size', 'product_variants.color', 'product_prices.priceType')->get();
        $general_settings_record = GeneralSetting::first();
        $decode_general_settings = ! empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
        $product_create_form_fields_values = $decode_general_settings['product_create_form_fields'] ?? null;
        $users = $this->userService->pluckUserFullName();
        $data = [
            'products' => $products,
            'product_create_form_fields_values' => $product_create_form_fields_values,
            'users' => $users,
            'priceTypeEnabled' => is_price_type_enabled(),
        ];

        return view('backend.pages_backend.products.index', $data);
    }

    public function inactive_products()
    {
        $products = $this->productService->inactive_products();
        $general_settings_record = GeneralSetting::first();
        $decode_general_settings = ! empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
        $product_create_form_fields_values = $decode_general_settings['product_create_form_fields'] ?? null;

        return view('backend.pages_backend.products.inactive_products', compact('products', 'product_create_form_fields_values'));
    }

    public function running_out_of_stock()
    {
        $products = $this->productService->running_out_of_stock();

        return view('backend.pages_backend.products.running_out_of_stock_products', compact('products'));
    }

    public function print_running_out_of_stock()
    {
        $products = $this->productService->running_out_of_stock();
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name.' '.Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');

        $data = [
            'products' => $products,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
        ];

        // render pdf
        $pdf_report = new DomPDF;
        $html = view('backend.pages_backend.products.print_running_out_of_stock', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'portrait');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);

        return $pdf_report->stream('Running Out of Stock Report - '.Carbon::now()->format('d-m-Y').'.pdf', ['Attachment' => false]);
    }

    public function print_out_of_stock()
    {
        $products = $this->productService->out_of_stock();
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name.' '.Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');

        $data = [
            'products' => $products,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
        ];

        // render pdf
        $pdf_report = new DomPDF;
        $html = view('backend.pages_backend.products.print_out_of_stock', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'portrait');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);

        return $pdf_report->stream('Out of Stock Report - '.Carbon::now()->format('d-m-Y').'.pdf', ['Attachment' => false]);
    }

    public function out_of_stock()
    {
        $products = $this->productService->out_of_stock();

        return view('backend.pages_backend.products.out_of_stock_products', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $parent_product_categories = ParentProductCategory::all();
        $product_categories = ProductCategory::all();
        // $branches = Branch::all(); // Branches are out of the product/stock workflow for now
        $brands = Brand::all();
        $units = Unit::all();
        $suppliers = Supplier::all();
        $todayDate = Carbon::now()->format('d-m-Y');
        $company_info = company_profile();
        $now = Carbon::today()->toDateString();

        $general_settings_record = GeneralSetting::first();
        $decode_general_settings = ! empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
        $product_create_form_fields_values = $decode_general_settings['product_create_form_fields'] ?? null;
        $sizes = Size::all();
        $colors = Color::all();
        $priceTypeEnabled = is_price_type_enabled();
        $priceTypes = $priceTypeEnabled ? PriceType::where('status', 1)->orderBy('name')->get() : collect();
        $countries = Country::orderBy('country_name')->get();

        $data = [
            'parent_product_categories' => $parent_product_categories,
            'product_categories' => $product_categories,
            // Sub categories for the cascading Parent Category > Category > Sub Category dropdowns.
            'product_sub_categories' => ProductSubCategory::orderBy('product_sub_category_name')->get(['id', 'product_category_id', 'product_sub_category_name', 'product_sub_category_status']),
            // 'branches' => $branches,
            'brands' => $brands,
            'units' => $units,
            'suppliers' => $suppliers,
            'todayDate' => $todayDate,
            'company_info' => $company_info,
            'now' => $now,
            'product_create_form_fields_values' => $product_create_form_fields_values,
            'sizes' => $sizes,
            'colors' => $colors,
            'priceTypeEnabled' => $priceTypeEnabled,
            'priceTypes' => $priceTypes,
            'countries' => $countries,
        ];

        return view('backend.pages_backend.products.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        try {
            $product = $this->productService->create_product($request);
            $message = 'Item saved successfully.';
            if ($request->has('enable_variants') && $request->enable_variants == '1') {
                $variantCount = $product->product_variants()->count();
                $message .= ' '.$variantCount.' variant(s) created.';
            }

            return redirect()->route('products.index')->with('messagesave', $message);
        } catch (ValidationException $e) {
            Log::error('Product validation error: '.json_encode($e->errors()));

            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Product save error: '.$e->getMessage().' | Trace: '.$e->getTraceAsString());

            return redirect()->back()
                ->with('messagedelete', 'Error: '.$e->getMessage())
                ->withInput();
        }
    }

    public function downloadImportTemplate(ProductCsvImportService $importService)
    {
        $productCount = Product::count();
        if ($productCount === 0) {
            return redirect()->route('products.index')
                ->with('messagedelete', 'No products to export yet. Add products first, then download the CSV.');
        }

        $filename = 'products_export_'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($importService) {
            $out = fopen('php://output', 'w');
            $importService->exportCsvContents($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);
    }

    public function downloadCollarImportCsv()
    {
        $candidates = [
            storage_path('app/exports/collar_tshirts_one_import.csv'),
            base_path('storage/app/exports/collar_tshirts_one_import.csv'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                $contents = file_get_contents($path);
                if ($contents !== false && ! str_starts_with($contents, "\xEF\xBB\xBF")) {
                    $contents = "\xEF\xBB\xBF".$contents;
                }

                return response($contents, 200, [
                    'Content-Type' => 'text/csv; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="collar_tshirts_one_import.csv"',
                ]);
            }
        }

        return redirect()->route('products.index')
            ->with('messagedelete', 'Collar import CSV not found. Ask an admin to regenerate it.');
    }

    public function importCsv(Request $request, ProductCsvImportService $importService)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'max:10240'],
        ]);

        $ext = strtolower($request->file('csv_file')->getClientOriginalExtension());
        if (! in_array($ext, ['csv', 'txt'], true)) {
            return redirect()->route('products.index')
                ->with('messagedelete', 'Please upload a .csv file.');
        }

        try {
            $result = $importService->import($request->file('csv_file'));
            $message = sprintf(
                'Import finished: %d created, %d updated, %d variant(s) created, %d variant(s) updated.',
                $result['created'],
                $result['updated'] ?? 0,
                $result['variants'],
                $result['variants_updated'] ?? 0
            );
            if (! empty($result['errors'])) {
                $message .= ' Notes: '.implode(' | ', array_slice($result['errors'], 0, 5));
                if (count($result['errors']) > 5) {
                    $message .= ' (+'.(count($result['errors']) - 5).' more)';
                }
            }

            return redirect()->route('products.index')->with('messagesave', $message);
        } catch (\Throwable $e) {
            Log::error('Product CSV import error: '.$e->getMessage());

            return redirect()->route('products.index')
                ->with('messagedelete', 'Import failed: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Product  $product
     * @return Response
     */
    /** The product details page (the eye icon on the product lists). Inactive products open too. */
    public function show($id)
    {
        abort_unless(Auth::user()->can('product-show'), 403);

        $product = Product::withTrashed()
            ->with(['parent_product_category', 'product_category', 'product_sub_category', 'brand', 'unit', 'supplier', 'discountCategory', 'product_prices.priceType'])
            ->findOrFail($id);

        return view('backend.pages_backend.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Product  $product
     * @return Response
     */
    public function edit($id)
    {
        $parent_product_categories = ParentProductCategory::all();
        $product_categories = ProductCategory::all();
        // $branches = Branch::all(); // Branches are out of the product/stock workflow for now
        $brands = Brand::all();
        $units = Unit::all();
        $suppliers = Supplier::all();
        $todayDate = Carbon::now()->format('d-m-Y');
        $product = Product::find($id);

        $product_image_decoded = isset($product->product_image)
            ? json_decode($product->product_image)
            : null;

        $product_gallery_decoded = isset($product->product_image_gallery)
            ? json_decode($product->product_image_gallery)
            : null;

        $general_settings_record = GeneralSetting::first();
        $decode_general_settings = ! empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
        $product_create_form_fields_values = $decode_general_settings['product_create_form_fields'] ?? null;
        $sizes = Size::all();
        $colors = Color::all();
        $product_variants = $product->product_variants()->with('size', 'color')->get();
        $priceTypeEnabled = is_price_type_enabled();
        $priceTypes = $priceTypeEnabled ? PriceType::where('status', 1)->orderBy('name')->get() : collect();
        if ($priceTypeEnabled) {
            $product->load('product_prices');
        }
        $countries = Country::orderBy('country_name')->get();

        $data = [
            'parent_product_categories' => $parent_product_categories,
            'product_categories' => $product_categories,
            // Sub categories for the cascading Parent Category > Category > Sub Category dropdowns.
            'product_sub_categories' => ProductSubCategory::orderBy('product_sub_category_name')->get(['id', 'product_category_id', 'product_sub_category_name', 'product_sub_category_status']),
            // 'branches' => $branches,
            'brands' => $brands,
            'units' => $units,
            'suppliers' => $suppliers,
            'todayDate' => $todayDate,
            'product' => $product,
            'product_image_decoded' => $product_image_decoded,
            'product_gallery_decoded' => $product_gallery_decoded,
            'product_create_form_fields_values' => $product_create_form_fields_values,
            'sizes' => $sizes,
            'colors' => $colors,
            'product_variants' => $product_variants,
            'priceTypeEnabled' => $priceTypeEnabled,
            'priceTypes' => $priceTypes,
            'countries' => $countries,
        ];

        return view('backend.pages_backend.products.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Product  $product
     * @return Response
     */
    public function update(Request $request, $id)
    {
        try {
            $product = $this->productService->edit_product($request, $id);
            $message = 'Item updated successfully.';
            if ($request->has('enable_variants') && $request->enable_variants == '1') {
                $variantCount = $product->product_variants()->count();
                $message .= ' '.$variantCount.' variant(s) updated.';
            }

            return redirect()->route('products.index')->with('messageupdate', $message);
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('messagedelete', 'Error: '.$e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $product = $this->productService->soft_delete_product($id);

        return redirect()->route('products.index')->with('messagedelete', 'Item deleted successfully.');
    }

    public function force_delete_product($id)
    {
        $product = $this->productService->force_delete_product($id);

        return redirect()->route('products.index')->with('messagedelete', 'Item permanently deleted successfully.');
    }

    public function restore_inactive_product($id)
    {
        $product = $this->productService->restore_inactive_product($id);

        return redirect()->route('products.index')->with('messagerestore', 'Item restored successfully.');
    }

    // delete product gallery photo
    public function delete_product_photo(Request $request)
    {

        $imageUrl = $request->evidencePhotoUrl;
        $imageKey = $request->evidencePhotoKey;
        $productRecordId = $request->recordId;
        $productRecord = Product::find($productRecordId);

        if (! $productRecord) {
            return response()->json(['success' => false, 'message' => 'Product record not found.']);
        }

        // Decode `product_image_gallery` JSON
        $product_gallery_array = json_decode($productRecord->product_image_gallery, true);

        // Check if photo exists
        if (isset($product_gallery_array)) {
            $updatedAttachments = array_filter($product_gallery_array, function ($item) use ($imageUrl) {
                return $item !== $imageUrl;
            });

            // Update the JSON field in the database
            $productRecord->product_image_gallery = json_encode(array_values($updatedAttachments));
            $productRecord->save();

            return response()->json(['success' => true, 'message' => 'Product photo deleted successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Product photo not found .']);
    }

    // search products
    public function search_products(Request $request)
    {
        $searched_products_data = $this->productService->filter_products($request);
        $products = Product::orderBy('created_at', 'desc')->with(/* 'branch', */ 'supplier', 'brand', 'unit', 'parent_product_category', 'product_category', 'product_variants.size', 'product_variants.color', 'product_prices.priceType')->get();

        $data = [
            'searched_data_string' => $searched_products_data['searched_data_string'],
            'searched_products' => $searched_products_data['searched_products'],
            'searched_products_count' => $searched_products_data['searched_products_count'],
            'product_create_form_fields_values' => $searched_products_data['product_create_form_fields_values'],
            'users' => $searched_products_data['users'],
            'products' => $products,
            'priceTypeEnabled' => is_price_type_enabled(),
        ];

        return view('backend.pages_backend.products.searched_products', $data);
    }
}
