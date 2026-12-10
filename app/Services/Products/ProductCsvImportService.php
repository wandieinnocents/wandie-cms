<?php

namespace App\Services\Products;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\Color;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductCsvImportService
{
    public const HEADERS = [
        'brand_id',
        'brand_name',
        'unit_id',
        'unit_name',
        'parent_product_category_id',
        'parent_category_name',
        'product_category_id',
        'product_category_name',
        'product_name',
        'supplier_id',
        'branch_id',
        'enable_variants',
        'size_id',
        'size_name',
        'color_id',
        'color_name',
        'stock_quantity',
        'cost_price',
        'selling_price',
        'stock_alert',
        'variant_sku',
    ];

    /**
     * @return array{created:int,updated:int,skipped:int,variants:int,variants_updated:int,errors:array<int,string>}
     */
    public function import(UploadedFile $file): array
    {
        $raw = file_get_contents($file->getRealPath());
        if ($raw === false || trim($raw) === '') {
            throw new \RuntimeException('Unable to read uploaded CSV.');
        }

        // Strip UTF-8 BOM (common when Excel saves CSV).
        if (str_starts_with($raw, "\xEF\xBB\xBF")) {
            $raw = substr($raw, 3);
        }

        $delimiter = $this->detectDelimiter($raw);
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $raw);
        rewind($handle);

        $headerRow = fgetcsv($handle, 0, $delimiter);
        if (! $headerRow) {
            fclose($handle);
            throw new \RuntimeException('CSV is empty.');
        }

        $headers = array_map(fn ($h) => $this->normalizeHeader((string) $h), $headerRow);
        $required = ['brand_id', 'unit_id', 'parent_product_category_id', 'product_category_id', 'product_name', 'supplier_id' /* , 'branch_id' */]; // Branches are out of the product/stock workflow for now
        foreach ($required as $col) {
            if (! in_array($col, $headers, true)) {
                fclose($handle);
                $found = implode(', ', array_filter($headers));
                throw new \RuntimeException(
                    "Missing required CSV column: {$col}. Found columns: {$found}. Tip: download the products CSV again and upload it without re-saving in Excel, or save as CSV UTF-8."
                );
            }
        }

        $grouped = [];
        $line = 1;
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if ($this->rowIsEmpty($row)) {
                continue;
            }

            $data = [];
            foreach ($headers as $i => $key) {
                if ($key === '') {
                    continue;
                }
                $data[$key] = $row[$i] ?? null;
            }

            $productName = trim((string) ($data['product_name'] ?? ''));
            if ($productName === '') {
                continue;
            }

            $grouped[$productName][] = [
                'line' => $line,
                'data' => $data,
            ];
        }
        fclose($handle);

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $variantsCreated = 0;
        $variantsUpdated = 0;
        $errors = [];

        foreach ($grouped as $productName => $rows) {
            try {
                $result = DB::transaction(function () use ($rows, $productName) {
                    $existing = Product::where('product_name', $productName)->first();
                    if ($existing) {
                        return $this->updateProductFromRows($existing, $rows);
                    }

                    return [
                        'action' => 'created',
                        'variants_created' => $this->createProductFromRows($productName, $rows),
                        'variants_updated' => 0,
                    ];
                });

                if (($result['action'] ?? '') === 'updated') {
                    $updated++;
                } else {
                    $created++;
                }
                $variantsCreated += (int) ($result['variants_created'] ?? 0);
                $variantsUpdated += (int) ($result['variants_updated'] ?? 0);
            } catch (\Throwable $e) {
                Log::error('Product CSV import failed', [
                    'product' => $productName,
                    'message' => $e->getMessage(),
                ]);
                $errors[] = "{$productName}: {$e->getMessage()}";
            }
        }

        return [
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
            'variants' => $variantsCreated,
            'variants_updated' => $variantsUpdated,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<int, array{line:int,data:array<string,mixed>}>  $rows
     * @return array{action:string,variants_created:int,variants_updated:int}
     */
    private function updateProductFromRows(Product $product, array $rows): array
    {
        $first = $rows[0]['data'];

        $product->supplier_id = (int) $first['supplier_id'];
        $product->brand_id = (int) $first['brand_id'];
        // $product->branch_id = (int) $first['branch_id']; // Branches are out of the product/stock workflow for now
        $product->parent_product_category_id = (int) $first['parent_product_category_id'];
        $product->product_category_id = (int) $first['product_category_id'];
        $product->unit_id = (int) $first['unit_id'];
        $product->updated_by = Auth::id();

        $created = 0;
        $updated = 0;
        $hasVariantRows = false;

        foreach ($rows as $row) {
            $data = $row['data'];
            $sizeId = $this->resolveSizeId($data);
            $colorId = $this->resolveColorId($data);

            if (! $sizeId && ! $colorId) {
                $product->product_stock_quantity = $this->nullableFloat($data['stock_quantity'] ?? null) ?? 0;
                $product->product_cost_price = $this->nullableFloat($data['cost_price'] ?? null) ?? 0;
                $product->product_selling_price = $this->nullableFloat($data['selling_price'] ?? null) ?? 0;
                $product->product_stock_alert = $this->nullableFloat($data['stock_alert'] ?? null) ?? 0;
                continue;
            }

            $hasVariantRows = true;
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('size_id', $sizeId)
                ->where('color_id', $colorId)
                ->first();

            if (! $variant) {
                $variant = new ProductVariant();
                $variant->product_id = $product->id;
                $variant->size_id = $sizeId;
                $variant->color_id = $colorId;
                $isNew = true;
            } else {
                $isNew = false;
            }

            $variant->stock_quantity = $this->nullableFloat($data['stock_quantity'] ?? null) ?? 0;
            $variant->cost_price = $this->nullableFloat($data['cost_price'] ?? null) ?? 0;
            $variant->selling_price = $this->nullableFloat($data['selling_price'] ?? null) ?? 0;
            $variant->stock_alert = $this->nullableFloat($data['stock_alert'] ?? null) ?? 0;
            $sku = trim((string) ($data['variant_sku'] ?? ''));
            if ($sku !== '') {
                $variant->variant_sku = $sku;
            } elseif ($isNew || empty($variant->variant_sku)) {
                $variant->variant_sku = $this->generateVariantSku($product, $sizeId, $colorId);
            }
            $variant->save();

            if ($isNew) {
                $created++;
            } else {
                $updated++;
            }
        }

        if (! $hasVariantRows && $created === 0 && $updated === 0) {
            // product-level only update already applied above
        }

        $product->save();

        return [
            'action' => 'updated',
            'variants_created' => $created,
            'variants_updated' => $updated,
        ];
    }

    /**
     * @param  array<int, array{line:int,data:array<string,mixed>}>  $rows
     */
    private function createProductFromRows(string $productName, array $rows): int
    {
        $first = $rows[0]['data'];

        $product = new Product();
        $product->supplier_id = (int) $first['supplier_id'];
        $product->brand_id = (int) $first['brand_id'];
        // $product->branch_id = (int) $first['branch_id']; // Branches are out of the product/stock workflow for now
        $product->parent_product_category_id = (int) $first['parent_product_category_id'];
        $product->product_category_id = (int) $first['product_category_id'];
        $product->unit_id = (int) $first['unit_id'];
        $product->product_created_date = Carbon::today()->toDateString();
        $product->product_name = $productName;
        $product->product_stock_quantity = 0;
        $product->product_cost_price = null;
        $product->product_selling_price = null;
        $product->product_status = 1;
        $product->product_type = 'product';
        $product->created_by = Auth::id();
        $product->updated_by = Auth::id();
        $product->save();

        $product->product_code = 'PRD-' . $product->id;
        $product->save();

        $saved = 0;
        $hasVariantRows = false;
        foreach ($rows as $row) {
            $data = $row['data'];
            $sizeId = $this->resolveSizeId($data);
            $colorId = $this->resolveColorId($data);

            if (! $sizeId && ! $colorId) {
                $product->product_stock_quantity = $this->nullableFloat($data['stock_quantity'] ?? null) ?? 0;
                $product->product_cost_price = $this->nullableFloat($data['cost_price'] ?? null) ?? 0;
                $product->product_selling_price = $this->nullableFloat($data['selling_price'] ?? null) ?? 0;
                $product->product_stock_alert = $this->nullableFloat($data['stock_alert'] ?? null) ?? 0;
                $product->save();
                continue;
            }

            $hasVariantRows = true;
            $variant = new ProductVariant();
            $variant->product_id = $product->id;
            $variant->size_id = $sizeId;
            $variant->color_id = $colorId;
            $variant->stock_quantity = $this->nullableFloat($data['stock_quantity'] ?? null) ?? 0;
            $variant->cost_price = $this->nullableFloat($data['cost_price'] ?? null) ?? 0;
            $variant->selling_price = $this->nullableFloat($data['selling_price'] ?? null) ?? 0;
            $variant->stock_alert = $this->nullableFloat($data['stock_alert'] ?? null) ?? 0;
            $sku = trim((string) ($data['variant_sku'] ?? ''));
            $variant->variant_sku = $sku !== '' ? $sku : $this->generateVariantSku($product, $sizeId, $colorId);
            $variant->save();
            $saved++;
        }

        if ($hasVariantRows && $saved === 0) {
            throw new \RuntimeException('No valid variant rows found.');
        }

        if (! $hasVariantRows && $saved === 0) {
            // product-level only create is valid
            return 0;
        }

        return $saved;
    }

    private function resolveSizeId(array $data): ?int
    {
        $id = $this->nullableInt($data['size_id'] ?? null);
        if ($id) {
            return $id;
        }

        $name = trim((string) ($data['size_name'] ?? ''));
        if ($name === '') {
            return null;
        }

        return Size::where('size_name', $name)->value('id');
    }

    private function resolveColorId(array $data): ?int
    {
        $id = $this->nullableInt($data['color_id'] ?? null);
        if ($id) {
            return $id;
        }

        $name = trim((string) ($data['color_name'] ?? ''));
        if ($name === '') {
            return null;
        }

        return Color::where('color_name', $name)->value('id');
    }

    private function generateVariantSku(Product $product, ?int $sizeId, ?int $colorId): string
    {
        $sku = $product->product_code ?? ('PRD-' . $product->id);

        if ($sizeId) {
            $size = Size::find($sizeId);
            if ($size) {
                $sku .= '-' . strtoupper(substr($size->size_name, 0, 3));
            }
        }

        if ($colorId) {
            $color = Color::find($colorId);
            if ($color) {
                $sku .= '-' . strtoupper(substr(str_replace(' ', '', $color->color_name), 0, 3));
            }
        }

        return $sku;
    }

    private function nullableInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private function nullableFloat($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $value = str_replace([',', ' '], '', $value);
        }

        if (! is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    private function normalizeHeader(string $header): string
    {
        $header = preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header;
        $header = trim($header);
        $header = trim($header, "\"'\xC2\xA0");

        return strtolower($header);
    }

    private function detectDelimiter(string $raw): string
    {
        $firstLine = strtok($raw, "\r\n") ?: '';
        $commas = substr_count($firstLine, ',');
        $semicolons = substr_count($firstLine, ';');
        $tabs = substr_count($firstLine, "\t");

        if ($semicolons > $commas && $semicolons >= $tabs) {
            return ';';
        }
        if ($tabs > $commas && $tabs >= $semicolons) {
            return "\t";
        }

        return ',';
    }

    private function rowIsEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    public function templateCsvContents(): string
    {
        $fh = fopen('php://temp', 'r+');
        // UTF-8 BOM helps Excel keep column names intact.
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, self::HEADERS);
        fputcsv($fh, [
            '1', 'Example Brand', '1', 'Pieces',
            '1', 'T-Shirts', '1', 'Collar Neck T-Shirts',
            'Example Product Name', '1', '1', '1',
            '1', 'XS', '1', 'White Red',
            '0', '5000', '8000', '', '',
        ]);
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $csv ?: '';
    }

    /**
     * Export all products (one row per variant) using the import CSV columns.
     * Writes to $out when provided; otherwise returns the full CSV string.
     *
     * @param  resource|null  $out
     */
    public function exportCsvContents($out = null): string
    {
        $ownsHandle = $out === null;
        $fh = $ownsHandle ? fopen('php://temp', 'r+') : $out;

        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, self::HEADERS);

        Product::query()
            ->with([
                'brand:id,brand_name',
                'unit:id,unit_name',
                'parent_product_category:id,parent_product_category_name',
                'product_category:id,product_category_name',
                'product_variants.size:id,size_name',
                'product_variants.color:id,color_name',
            ])
            ->orderBy('id')
            ->chunkById(200, function ($products) use ($fh) {
                foreach ($products as $product) {
                    $base = [
                        $product->brand_id,
                        optional($product->brand)->brand_name,
                        $product->unit_id,
                        optional($product->unit)->unit_name,
                        $product->parent_product_category_id,
                        optional($product->parent_product_category)->parent_product_category_name,
                        $product->product_category_id,
                        optional($product->product_category)->product_category_name,
                        $product->product_name,
                        $product->supplier_id,
                        $product->branch_id,
                    ];

                    $variants = $product->product_variants;
                    if ($variants->isNotEmpty()) {
                        foreach ($variants as $variant) {
                            fputcsv($fh, array_merge($base, [
                                '1',
                                $variant->size_id,
                                optional($variant->size)->size_name,
                                $variant->color_id,
                                optional($variant->color)->color_name,
                                $variant->stock_quantity ?? 0,
                                $variant->cost_price ?? '',
                                $variant->selling_price ?? '',
                                $variant->stock_alert ?? '',
                                $variant->variant_sku ?? '',
                            ]));
                        }
                        continue;
                    }

                    fputcsv($fh, array_merge($base, [
                        '0',
                        '',
                        '',
                        '',
                        '',
                        $product->product_stock_quantity ?? 0,
                        $product->product_cost_price ?? '',
                        $product->product_selling_price ?? '',
                        $product->product_stock_alert ?? '',
                        '',
                    ]));
                }
            });

        if (! $ownsHandle) {
            return '';
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $csv ?: '';
    }
}
