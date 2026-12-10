<?php

namespace App\Services\Products;

use Illuminate\Http\Request;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductPrice;
use App\Models\PriceType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Models\GeneralSetting;
use App\Services\Users\UserService;
use Carbon\Carbon;


class ProductService
{

    public function get_all_products()
    {
        $products = Product::with('product_category')->get();
        return $products;
    }

    public function inactive_products()
    {
        $products = Product::onlyTrashed()->with('product_variants.size', 'product_variants.color')->get();
        return $products;
    }

    public function running_out_of_stock()
    {
        $products = Product::where('product_stock_quantity', '>', 0)
            ->whereColumn('product_stock_quantity', '<', 'product_stock_alert')
            ->with('product_variants.size', 'product_variants.color')
            ->get();
        return $products;
    }

    public function out_of_stock()
    {
        $products = Product::where('product_stock_quantity', '<=', 0)
            ->with('product_variants.size', 'product_variants.color')
            ->get();
        return $products;
    }



    public function create_product(Request $request)
    {
        // Get product type - default to 'product' if not provided
        $productType = $request->input('product_type', 'product');
        
        // Log for debugging
        Log::info('Creating product with type: ' . $productType, ['request_data' => $request->except(['product_image', 'product_image_gallery'])]);
        
        // Variants (size & colour) are switched off for now: not required in this project.
        // $hasVariants = is_product_variants_enabled() && $productType === 'product' && $request->has('enable_variants') && $request->enable_variants == '1';
        $hasVariants = false;

        // Dynamic price types (Retail/Wholesale/...) replace the flat selling price when enabled
        $priceTypeEnabled = is_price_type_enabled() && $productType === 'product' && !$hasVariants;
        $retailPriceTypeId = $priceTypeEnabled ? PriceType::where('name', 'Retail')->value('id') : null;

        $validationRules = [
            'product_code' => 'nullable',
            'product_type' => 'required|in:product,service',
            'supplier_id' => 'required',
            'brand_id' => 'required',
            // 'branch_id' => 'required', // Branches are out of the product/stock workflow for now
            'parent_product_category_id' => 'required',
            // The category must belong to the chosen parent, and the (optional) sub category to the category.
            'product_category_id' => ['required', Rule::exists('product_categories', 'id')->where('parent_product_category_id', $request->input('parent_product_category_id'))],
            'product_sub_category_id' => ['nullable', Rule::exists('product_sub_categories', 'id')->where('product_category_id', $request->input('product_category_id'))->whereNull('deleted_at')],
            'unit_id' => 'required',
            'product_created_date' => 'required',
            'product_expiry_date' => 'nullable',
            'product_name' => 'required|string|unique:products,product_name',
            'product_stock_quantity' => 'nullable',
            'product_cost_price' => 'nullable',
            'product_selling_price' => ($hasVariants || $priceTypeEnabled) ? 'nullable' : 'required',
            'discount_category_id' => ['nullable', 'required_with:discount_type', 'integer', Rule::exists('discount_categories', 'id')->whereNull('deleted_at')],
            'discount_type' => 'nullable|in:percent,fixed',
            'discount_value' => array_filter(['nullable', 'required_with:discount_type', 'integer', 'min:1',
                $request->discount_type === 'percent' ? 'max:100' : null,
                $request->discount_type === 'fixed' && $request->filled('product_selling_price') ? 'lt:product_selling_price' : null]),
            'discount_starts_at' => 'nullable|date',
            'discount_ends_at' => 'nullable|date|after_or_equal:discount_starts_at',
            'product_status' => 'required',
            'product_description' => 'nullable',
            'product_stock_alert' => 'nullable',
            'product_image' => 'nullable|mimes:doc,pdf,docx,zip,jpeg,jpg,webp,tif,csv,txt,xlx,xls,png',
            'product_image_gallery' => 'nullable|array',
            'product_image_gallery.*' => 'image|mimes:jpeg,jpg,png,webp,gif|max:4096',
            'remove_gallery_photos' => 'nullable|array',
            'remove_gallery_photos.*' => 'string',
            // 'enable_variants' => 'nullable', // variants switched off
            // 'variants' => $hasVariants ? 'required|array|min:1' : 'nullable', // variants switched off
            // 'variants.*.size_id' => 'nullable', // variants switched off
            // 'variants.*.color_id' => 'nullable', // variants switched off
            // 'variants.*.stock_quantity' => 'nullable|numeric|min:0', // variants switched off
            // 'variants.*.cost_price' => 'nullable|numeric|min:0', // variants switched off
            // 'variants.*.selling_price' => 'required|numeric|min:0', // variants switched off
            // 'variants.*.stock_alert' => 'nullable|numeric|min:0', // variants switched off
            // 'variants.*.variant_sku' => 'nullable|string', // variants switched off
            'prices' => 'nullable|array',
            'prices.*' => 'nullable|numeric|min:0',
        ];

        if ($priceTypeEnabled && $retailPriceTypeId) {
            $validationRules["prices.$retailPriceTypeId"] = 'required|numeric|min:0';
        }

        $validatedData = $request->validate($validationRules, [
            'product_category_id.exists' => 'Choose a category that belongs to the selected parent category.',
            'product_sub_category_id.exists' => 'Choose a sub category that belongs to the selected category.',
        ]);

        $product = new Product();
        $product->supplier_id    = $request->supplier_id;
        $product->brand_id     = $request->brand_id;
        // $product->branch_id     = $request->branch_id; // Branches are out of the product/stock workflow for now
        $product->parent_product_category_id     = $request->parent_product_category_id;
        $product->product_category_id     = $request->product_category_id;
        $product->product_sub_category_id     = $request->filled('product_sub_category_id') ? $request->product_sub_category_id : null;
        $product->unit_id     = $request->unit_id;
        $product->product_created_date     = $request->product_created_date;
        $product->product_expiry_date     = $productType === 'product' ? $request->product_expiry_date : null;
        $product->product_name     = $request->product_name;
        $product->product_stock_quantity     = $productType === 'product' ? $request->product_stock_quantity : null;
        $product->product_cost_price     = $request->product_cost_price;
        $product->product_selling_price     = $request->product_selling_price;
        $this->applyDiscount($product, $request);
        $product->product_status     = $request->product_status;
        $product->product_description     = $request->product_description;
        $product->product_stock_alert     = $productType === 'product' ? $request->product_stock_alert : null;
        $product->product_type     = $productType;
        $product->created_by     = Auth::user()->id;
        $product->updated_by     = Auth::user()->id;

        // product_image
        if ($request->hasfile('product_image')) {
            $file               = $request->file('product_image');
            $extension          = $file->getClientOriginalExtension();
            $filename           = time() . '.' . $extension;
            $file->move(public_upload_path('product_images'), $filename);
            $product->product_image   = json_encode(public_upload_url('product_images', $filename));
        }

        $product_image_gallery_array = [];
        if ($request->hasfile('product_image_gallery')) {
            $productGalleryPaths = []; // Array to store image URLs
            foreach ($request->file('product_image_gallery') as $file) {
                $extension = $file->getClientOriginalExtension(); // Get image extension
                $filename  = time() . rand(1, 1000) . '.' . $extension; // Ensure unique filenames
                $file->move(public_upload_path('product_image_gallery'), $filename);

                $productGalleryPaths[] = public_upload_url('product_image_gallery', $filename);
            }
            $product_image_gallery_array = json_encode($productGalleryPaths);
            $product->product_image_gallery = $product_image_gallery_array;
        }

        // dd($product);
        $product->save();

        // generate product code
        $product_unique_id = $product->id;
        $product_code = Product::find($product_unique_id);
        $product_code->product_code = 'PRD-' . $product_unique_id;
        $product_code->save();

        // Variants (size & colour) are switched off for now: not required in this project.
        /*
        // Handle product variants if enabled (only for products)
        if (is_product_variants_enabled() && $productType === 'product' && $request->has('enable_variants') && $request->enable_variants == '1') {
            try {
                $this->createProductVariants($product, $request);
            } catch (\Exception $e) {
                // Log the error and throw it so controller can handle it
                Log::error('Error creating product variants: ' . $e->getMessage());
                throw new \Exception('Failed to create product variants: ' . $e->getMessage());
            }
        }
        */

        if ($priceTypeEnabled) {
            $this->syncProductPrices($product, $request);
        }

        return $product;
    }

    public function edit_product(Request $request, $id)
    {
        // Get product type
        $productType = $request->input('product_type', 'product');
        
        // Variants (size & colour) are switched off for now: not required in this project.
        // $hasVariants = $productType === 'product' && $request->has('enable_variants') && $request->enable_variants == '1';
        $hasVariants = false;

        // Dynamic price types (Retail/Wholesale/...) replace the flat selling price when enabled
        $priceTypeEnabled = is_price_type_enabled() && $productType === 'product' && !$hasVariants;
        $retailPriceTypeId = $priceTypeEnabled ? PriceType::where('name', 'Retail')->value('id') : null;

        $validationRules = [
            'product_code' => 'nullable',
            'product_type' => 'required|in:product,service',
            'supplier_id' => 'required',
            'brand_id' => 'required',
            // 'branch_id' => 'required', // Branches are out of the product/stock workflow for now
            'parent_product_category_id' => 'required',
            // The category must belong to the chosen parent, and the (optional) sub category to the category.
            'product_category_id' => ['required', Rule::exists('product_categories', 'id')->where('parent_product_category_id', $request->input('parent_product_category_id'))],
            'product_sub_category_id' => ['nullable', Rule::exists('product_sub_categories', 'id')->where('product_category_id', $request->input('product_category_id'))->whereNull('deleted_at')],
            'unit_id' => 'required',
            'product_created_date' => 'required',
            'product_expiry_date' => 'nullable',
            'product_name' => 'required|string|unique:products,product_name,' . $id . '|max:255',
            'product_stock_quantity' => 'nullable',
            'product_cost_price' => 'nullable',
            'product_selling_price' => ($hasVariants || $priceTypeEnabled) ? 'nullable' : 'required',
            'discount_category_id' => ['nullable', 'required_with:discount_type', 'integer', Rule::exists('discount_categories', 'id')->whereNull('deleted_at')],
            'discount_type' => 'nullable|in:percent,fixed',
            'discount_value' => array_filter(['nullable', 'required_with:discount_type', 'integer', 'min:1',
                $request->discount_type === 'percent' ? 'max:100' : null,
                $request->discount_type === 'fixed' && $request->filled('product_selling_price') ? 'lt:product_selling_price' : null]),
            'discount_starts_at' => 'nullable|date',
            'discount_ends_at' => 'nullable|date|after_or_equal:discount_starts_at',
            'product_status' => 'required',
            'product_description' => 'nullable',
            'product_stock_alert' => 'nullable',
            'product_image' => 'nullable|mimes:doc,pdf,docx,zip,jpeg,jpg,webp,tif,csv,txt,xlx,xls,png',
            'product_image_gallery' => 'nullable|array',
            'product_image_gallery.*' => 'image|mimes:jpeg,jpg,png,webp,gif|max:4096',
            'remove_gallery_photos' => 'nullable|array',
            'remove_gallery_photos.*' => 'string',
            // 'enable_variants' => 'nullable', // variants switched off
            // 'variants' => $hasVariants ? 'required|array|min:1' : 'nullable', // variants switched off
            // 'variants.*.id' => 'nullable|exists:product_variants,id', // variants switched off
            // 'variants.*.size_id' => 'nullable', // variants switched off
            // 'variants.*.color_id' => 'nullable', // variants switched off
            // 'variants.*.stock_quantity' => 'nullable|numeric|min:0', // variants switched off
            // 'variants.*.cost_price' => 'nullable|numeric|min:0', // variants switched off
            // 'variants.*.selling_price' => 'required|numeric|min:0', // variants switched off
            // 'variants.*.stock_alert' => 'nullable|numeric|min:0', // variants switched off
            // 'variants.*.variant_sku' => 'nullable|string', // variants switched off
            'prices' => 'nullable|array',
            'prices.*' => 'nullable|numeric|min:0',
        ];

        if ($priceTypeEnabled && $retailPriceTypeId) {
            $validationRules["prices.$retailPriceTypeId"] = 'required|numeric|min:0';
        }

        $validatedData = $request->validate($validationRules, [
            'product_category_id.exists' => 'Choose a category that belongs to the selected parent category.',
            'product_sub_category_id.exists' => 'Choose a sub category that belongs to the selected category.',
        ]);

        $product = Product::findOrFail($id);
        $product->supplier_id    = $request->supplier_id;
        $product->brand_id     = $request->brand_id;
        // $product->branch_id     = $request->branch_id; // Branches are out of the product/stock workflow for now
        $product->parent_product_category_id     = $request->parent_product_category_id;
        $product->product_category_id     = $request->product_category_id;
        $product->product_sub_category_id     = $request->filled('product_sub_category_id') ? $request->product_sub_category_id : null;
        $product->unit_id     = $request->unit_id;
        $product->product_created_date     = $request->product_created_date;
        $product->product_expiry_date     = $productType === 'product' ? $request->product_expiry_date : null;
        $product->product_name     = $request->product_name;
        $product->product_stock_quantity     = $productType === 'product' ? $request->product_stock_quantity : null;
        $product->product_cost_price     = $request->product_cost_price;
        $product->product_selling_price     = $request->product_selling_price;
        $this->applyDiscount($product, $request);
        $product->product_status     = $request->product_status;
        $product->product_description     = $request->product_description;
        $product->product_stock_alert     = $productType === 'product' ? $request->product_stock_alert : null;
        $product->product_type     = $productType;
        $product->created_by     = Auth::user()->id;
        $product->updated_by     = Auth::user()->id;

        // product_image
        if ($request->hasfile('product_image')) {
            $file               = $request->file('product_image');
            $extension          = $file->getClientOriginalExtension();
            $filename           = time() . '.' . $extension;
            $file->move(public_upload_path('product_images'), $filename);
            $product->product_image   = json_encode(public_upload_url('product_images', $filename));
        }


        //previous saved images

        $existing_product_gallery_photos = $product && $product->product_image_gallery ? json_decode($product->product_image_gallery, true) : [];

        // Photos ticked for removal on the edit form. Only photos of this product are touched.
        $photos_to_remove = array_intersect((array) $request->input('remove_gallery_photos', []), (array) $existing_product_gallery_photos);
        if ($photos_to_remove) {
            $existing_product_gallery_photos = array_values(array_diff((array) $existing_product_gallery_photos, $photos_to_remove));
            foreach ($photos_to_remove as $removed_photo) {
                delete_public_upload($removed_photo);
            }
        }

        $product_image_gallery_array = [];
        $productGalleryPaths = [];

        if ($request->hasfile('product_image_gallery')) {
            foreach ($request->file('product_image_gallery') as $file) {
                $extension = $file->getClientOriginalExtension(); // Get image extension
                $filename  = time() . rand(1, 1000) . '.' . $extension; // Ensure unique filenames
                $file->move(public_upload_path('product_image_gallery'), $filename);

                $productGalleryPaths[] = public_upload_url('product_image_gallery', $filename);
            }
        }

        $updated_photo_gallery_array = array_merge($existing_product_gallery_photos, $productGalleryPaths);
        $product->product_image_gallery = json_encode($updated_photo_gallery_array);
        $product->save();

        // generate product code
        $product_unique_id = $product->id;
        $product_code = Product::find($product_unique_id);
        $product_code->product_code = 'PRD-' . $product_unique_id;
        $product_code->save();

        // Variants (size & colour) are switched off for now: not required in this project.
        // Saving a product no longer adds, changes or removes variant rows.
        /*
        // Handle product variants if enabled (only for products)
        if ($productType === 'product' && $request->has('enable_variants') && $request->enable_variants == '1') {
            try {
                $this->updateProductVariants($product, $request);
            } catch (\Exception $e) {
                // Log the error and throw it so controller can handle it
                Log::error('Error updating product variants: ' . $e->getMessage());
                throw new \Exception('Failed to update product variants: ' . $e->getMessage());
            }
        } else {
            // If variants disabled or product type is service, remove existing variants
            if ($productType === 'service' || !$request->has('enable_variants') || $request->enable_variants != '1') {
                $product->product_variants()->delete();
            }
        }
        */

        if ($priceTypeEnabled) {
            $this->syncProductPrices($product, $request);
        }

        return $product;
    }

    public function soft_delete_product($id)
    {
        $product = Product::find($id);
        $product->delete();
        return $product;
    }


    //  //restore trashed branch
    public function restore_inactive_product($id)
    {
        $product = Product::onlyTrashed()->find($id);
        $product->restore();
        return $product;
    }

    // //force delete branch
    public function force_delete_product($id)
    {
        $product = Product::onlyTrashed()->find($id);
        $product->forceDelete();
        return $product;
    }


    //search product
    public function filter_products($request)
    {
        // dd("filter products");

        $query = Product::query();
        $searched_data_string = null;

        if (isset($request['product_id']) && !empty($request['product_id'])) {
            $query->where('id', $request['product_id']);
            $searched_data_string = "Showing specific product 🚀";
        } elseif (isset($request['product_name']) && !empty($request['product_name'])) {
            $query->where('product_name', 'like', '%' . $request['product_name'] . '%');
            $searched_data_string = "Showing products 🚀 with name like " . $request['product_name'];
        } elseif (!empty($request['dates'])) {
            switch ($request['dates']) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    $searched_data_string = "Showing  records of all products 🚀 registered today ";
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', Carbon::yesterday());
                    $searched_data_string = "Showing  records of all products 🚀 registered yesterday ";
                    break;
                case 'custom_date':
                    if (!empty($request['custom_date'])) {
                        $query->whereDate('created_at', $request['custom_date']);
                        $searched_data_string = "Showing  records of all products 🚀 registered on  " . long_date($request['custom_date']);
                    }
                    break;
                case 'custom_date_range':
                    if (!empty($request['start_date']) && !empty($request['end_date'])) {
                        $query->whereBetween('created_at', [$request['start_date'], $request['end_date']]);
                        $searched_data_string = "Showing  records of all products  🚀 registered between " . long_date($request['start_date']) . " and " . long_date($request['end_date']);
                    }
                    break;
            }
        }

        $products_searched_all = $query->with('product_variants.size', 'product_variants.color', 'product_prices.priceType')->get();
        $searched_products = $query->with('product_variants.size', 'product_variants.color', 'product_prices.priceType')->paginate(50);
        $general_settings_record = GeneralSetting::first();
        $decode_general_settings = !empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
        $product_create_form_fields_values = $decode_general_settings['product_create_form_fields'] ?? null;
        $users = app('App\Services\Users\UserService')->pluckUserFullName();

        $data = [
            'searched_data_string' => $searched_data_string,
            'searched_products' => $searched_products,
            'searched_products_count' => $products_searched_all->count(),
            'product_create_form_fields_values' => $product_create_form_fields_values,
            'users' => $users
        ];


        return $data;
    }

    /**
     * Create product variants
     */
    private function createProductVariants(Product $product, Request $request)
    {
        if (!$request->has('variants') || !is_array($request->variants) || empty($request->variants)) {
            throw new \Exception('At least one variant is required when variants are enabled.');
        }
        
        $savedCount = 0;
        foreach ($request->variants as $variantData) {
            // At least size_id or color_id must be set, or both can be null for a base variant
            $sizeId = !empty($variantData['size_id']) ? $variantData['size_id'] : null;
            $colorId = !empty($variantData['color_id']) ? $variantData['color_id'] : null;
            
            // Validate that selling_price is provided
            if (empty($variantData['selling_price'])) {
                throw new \Exception('Selling price is required for all variants.');
            }
            
            try {
                $variant = new ProductVariant();
                $variant->product_id = $product->id;
                $variant->size_id = $sizeId;
                $variant->color_id = $colorId;
                $variant->stock_quantity = $variantData['stock_quantity'] ?? 0;
                $variant->cost_price = !empty($variantData['cost_price']) ? $variantData['cost_price'] : null;
                $variant->selling_price = $variantData['selling_price'];
                $variant->stock_alert = !empty($variantData['stock_alert']) ? $variantData['stock_alert'] : null;
                $variant->variant_sku = !empty($variantData['variant_sku']) ? $variantData['variant_sku'] : $this->generateVariantSku($product, $variantData);
                $variant->save();
                $savedCount++;
            } catch (\Illuminate\Database\QueryException $e) {
                // Handle unique constraint violations
                if ($e->getCode() == 23000) {
                    throw new \Exception('A variant with this size and color combination already exists for this product.');
                }
                throw $e;
            }
        }
        
        if ($savedCount === 0) {
            throw new \Exception('No valid variants were created. Please ensure at least one variant has valid data.');
        }
    }

    /**
     * Update product variants
     */
    private function updateProductVariants(Product $product, Request $request)
    {
        $existingVariantIds = [];
        
        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $variantData) {
                if (isset($variantData['size_id']) || isset($variantData['color_id'])) {
                    if (isset($variantData['id']) && $variantData['id']) {
                        // Update existing variant
                        $variant = ProductVariant::find($variantData['id']);
                        if ($variant && $variant->product_id == $product->id) {
                            $variant->size_id = $variantData['size_id'] ?? null;
                            $variant->color_id = $variantData['color_id'] ?? null;
                            $variant->stock_quantity = $variantData['stock_quantity'] ?? 0;
                            $variant->cost_price = $variantData['cost_price'] ?? null;
                            $variant->selling_price = $variantData['selling_price'] ?? $product->product_selling_price;
                            $variant->stock_alert = $variantData['stock_alert'] ?? null;
                            if (isset($variantData['variant_sku'])) {
                                $variant->variant_sku = $variantData['variant_sku'];
                            }
                            $variant->save();
                            $existingVariantIds[] = $variant->id;
                        }
                    } else {
                        // Create new variant
                        $variant = new ProductVariant();
                        $variant->product_id = $product->id;
                        $variant->size_id = $variantData['size_id'] ?? null;
                        $variant->color_id = $variantData['color_id'] ?? null;
                        $variant->stock_quantity = $variantData['stock_quantity'] ?? 0;
                        $variant->cost_price = $variantData['cost_price'] ?? null;
                        $variant->selling_price = $variantData['selling_price'] ?? $product->product_selling_price;
                        $variant->stock_alert = $variantData['stock_alert'] ?? null;
                        $variant->variant_sku = $variantData['variant_sku'] ?? $this->generateVariantSku($product, $variantData);
                        $variant->save();
                        $existingVariantIds[] = $variant->id;
                    }
                }
            }
        }

        // Delete variants that were removed
        $product->product_variants()->whereNotIn('id', $existingVariantIds)->delete();
    }

    /**
     * Sync per-price-type prices for a product from a `prices[price_type_id] => price` map.
     * Unlike variants, price types are a fixed admin-managed list (not user-added rows), so
     * one method covers both create and edit: upsert non-empty values, remove blanked-out ones.
     */
    private function syncProductPrices(Product $product, Request $request)
    {
        $prices = $request->input('prices', []);

        if (!is_array($prices)) {
            return;
        }

        foreach ($prices as $priceTypeId => $price) {
            if ($price === null || $price === '') {
                ProductPrice::where('product_id', $product->id)
                    ->where('price_type_id', $priceTypeId)
                    ->delete();
                continue;
            }

            ProductPrice::updateOrCreate(
                ['product_id' => $product->id, 'price_type_id' => $priceTypeId],
                ['price' => $price]
            );
        }
    }

    /**
     * Generate variant SKU
     */
    private function generateVariantSku(Product $product, array $variantData)
    {
        $sku = $product->product_code ?? 'PRD-' . $product->id;
        
        if (isset($variantData['size_id']) && $variantData['size_id']) {
            $size = \App\Models\Size::find($variantData['size_id']);
            if ($size) {
                $sku .= '-' . strtoupper(substr($size->size_name, 0, 3));
            }
        }
        
        if (isset($variantData['color_id']) && $variantData['color_id']) {
            $color = \App\Models\Color::find($variantData['color_id']);
            if ($color) {
                $sku .= '-' . strtoupper(substr($color->color_name, 0, 3));
            }
        }
        
        return $sku;
    }

    /** Discount fields from the product form; no discount type clears the discount. */
    private function applyDiscount(Product $product, Request $request): void
    {
        $type = $request->input('discount_type');
        $hasDiscount = in_array($type, ['percent', 'fixed'], true) && (int) $request->input('discount_value') > 0;

        $product->discount_category_id = $hasDiscount ? ((int) $request->input('discount_category_id') ?: null) : null;
        $product->discount_type = $hasDiscount ? $type : null;
        $product->discount_value = $hasDiscount ? (int) $request->input('discount_value') : null;
        $product->discount_starts_at = $hasDiscount ? ($request->input('discount_starts_at') ?: null) : null;
        $product->discount_ends_at = $hasDiscount ? ($request->input('discount_ends_at') ?: null) : null;
    }
}
