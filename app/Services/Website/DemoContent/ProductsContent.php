<?php

namespace App\Services\Website\DemoContent;

/**
 * Product catalogue, transferred from the existing Products backend (brands, units, suppliers,
 * parent categories, categories, discount categories and products). It is written back through
 * the same models and tables the admin uses.
 *
 * Matching: brands, units, suppliers and categories by name; discount categories by slug;
 * products by their seed key (stable even if an administrator renames the product).
 *
 * Product images: 'image' is the file name in public/uploads/product_images; 'image_source' is
 * the photo (under public/) it is restored from when that file is missing.
 */
class ProductsContent
{
    public static function brands(): array
    {
        return [
            'Hima Cement' => 'Portland cement made in Kasese, Uganda.',
            'Tororo Cement' => 'Cement and steel products from Tororo, Uganda.',
            'Roofings' => 'Steel roofing sheets and reinforcement bars made in Uganda.',
            'Uganda Baati' => 'Pre-painted and galvanised roofing sheets.',
            'Sadolin' => 'Decorative and protective paints.',
            'Crown Paints' => 'Interior and exterior paints and coatings.',
            'Ingco' => 'Power tools and hand tools for trade and home use.',
            'Tolsen' => 'Hand tools and site equipment.',
        ];
    }

    public static function units(): array
    {
        return ['Bag', 'Sheet', 'Piece', 'Bucket', 'Length', 'Box'];
    }

    public static function suppliers(): array
    {
        return ['General Supplier'];
    }

    /** parent category => its categories */
    public static function categories(): array
    {
        return [
            'Building Materials' => ['Cement & Concrete', 'Roofing'],
            'Finishing Materials' => ['Paints & Finishes'],
            'Tools & Equipment' => ['Hand & Power Tools'],
        ];
    }

    public static function discountCategories(): array
    {
        return [
            ['slug' => 'seasonal-offer', 'name' => 'Seasonal Offer', 'description' => 'Limited time prices for the building season.'],
            ['slug' => 'clearance-sale', 'name' => 'Clearance Sale', 'description' => 'Reduced prices to clear remaining stock.'],
            ['slug' => 'bulk-purchase', 'name' => 'Bulk Purchase', 'description' => 'Lower prices for contractors buying in quantity.'],
        ];
    }

    public static function products(): array
    {
        $p = fn (array $item) => $item + ['supplier' => 'General Supplier', 'status' => 1, 'discount' => null];

        return array_map($p, [
            ['key' => 'product-hima-cement-42-5n', 'name' => 'Hima Cement 42.5N', 'category' => 'Cement & Concrete', 'brand' => 'Hima Cement', 'unit' => 'Bag',
                'cost' => 33500, 'price' => 36000, 'stock' => 420, 'alert' => 80,
                'description' => 'High strength 50kg cement for foundations, columns, slabs and structural concrete.',
                'image' => 'seed-hima-cement-425n.jpg', 'image_source' => 'assets/frontend_assets/img/products/cem-01.jpg'],
            ['key' => 'product-tororo-cement-32-5r', 'name' => 'Tororo Cement 32.5R', 'category' => 'Cement & Concrete', 'brand' => 'Tororo Cement', 'unit' => 'Bag',
                'cost' => 30500, 'price' => 33000, 'stock' => 260, 'alert' => 60,
                'description' => 'General purpose 50kg cement for mortar, plastering and blockwork.',
                'image' => 'seed-tororo-cement-325r.jpg', 'image_source' => 'assets/frontend_assets/img/products/cem-04.jpg'],
            ['key' => 'product-deformed-steel-bar-y12', 'name' => 'Deformed Steel Bar Y12', 'category' => 'Cement & Concrete', 'brand' => 'Roofings', 'unit' => 'Length',
                'cost' => 44000, 'price' => 48000, 'stock' => 35, 'alert' => 40,
                'description' => 'High yield 12mm ribbed reinforcement bar, 12 metre length, for beams, columns and slabs.',
                'discount' => ['category' => 'bulk-purchase', 'type' => 'percent', 'value' => 5],
                'image' => 'seed-deformed-steel-bar-y12.jpg', 'image_source' => 'assets/frontend_assets/img/products/stl-01.jpg'],
            ['key' => 'product-pre-painted-iron-sheet-g28', 'name' => 'Pre-painted Iron Sheet G28', 'category' => 'Roofing', 'brand' => 'Uganda Baati', 'unit' => 'Sheet',
                'cost' => 38500, 'price' => 42000, 'stock' => 300, 'alert' => 50,
                'description' => 'Corrugated 3 metre roofing sheet with a long lasting colour coating.',
                'image' => 'seed-pre-painted-iron-sheet-g28.jpg', 'image_source' => 'assets/frontend_assets/img/products/rf-01.jpg'],
            ['key' => 'product-box-profile-sheet-g26-maroon', 'name' => 'Box Profile Sheet G26 Maroon', 'category' => 'Roofing', 'brand' => 'Roofings', 'unit' => 'Sheet',
                'cost' => 55000, 'price' => 62000, 'stock' => 140, 'alert' => 30,
                'description' => 'Modern 3 metre box profile roofing sheet in maroon, thicker 26 gauge.',
                'discount' => ['category' => 'clearance-sale', 'type' => 'fixed', 'value' => 4000],
                'image' => 'seed-box-profile-sheet-g26-maroon.jpg', 'image_source' => 'assets/frontend_assets/img/products/rf-02.jpg'],
            ['key' => 'product-roofing-nails-with-washers', 'name' => 'Roofing Nails with Washers', 'category' => 'Roofing', 'brand' => 'Roofings', 'unit' => 'Box',
                'cost' => 21000, 'price' => 25000, 'stock' => 90, 'alert' => 20,
                'description' => 'Galvanised twisted shank nails with rubber washers, 5kg box.',
                'image' => 'seed-roofing-nails-with-washers.jpg', 'image_source' => 'assets/frontend_assets/img/products/rf-04.jpg'],
            ['key' => 'product-sadolin-silk-vinyl-emulsion-20l', 'name' => 'Sadolin Silk Vinyl Emulsion 20L', 'category' => 'Paints & Finishes', 'brand' => 'Sadolin', 'unit' => 'Bucket',
                'cost' => 210000, 'price' => 245000, 'stock' => 48, 'alert' => 10,
                'description' => 'Washable silk finish for interior walls and ceilings.',
                'image' => 'seed-sadolin-silk-vinyl-emulsion-20l.jpg', 'image_source' => 'assets/frontend_assets/img/products/pt-01.jpg'],
            ['key' => 'product-crown-weatherguard-exterior-20l', 'name' => 'Crown Weatherguard Exterior 20L', 'category' => 'Paints & Finishes', 'brand' => 'Crown Paints', 'unit' => 'Bucket',
                'cost' => 270000, 'price' => 310000, 'stock' => 26, 'alert' => 8,
                'description' => 'Weather resistant exterior paint that resists fading, damp and algae.',
                'discount' => ['category' => 'seasonal-offer', 'type' => 'percent', 'value' => 10],
                'image' => 'seed-crown-weatherguard-exterior-20l.jpg', 'image_source' => 'assets/frontend_assets/img/products/pt-02.jpg'],
            ['key' => 'product-sadolin-wall-putty-20kg', 'name' => 'Sadolin Wall Putty 20kg', 'category' => 'Paints & Finishes', 'brand' => 'Sadolin', 'unit' => 'Bag',
                'cost' => 34000, 'price' => 42000, 'stock' => 75, 'alert' => 15,
                'description' => 'Fine skim coat for a smooth wall surface before painting.',
                'image' => 'seed-sadolin-wall-putty-20kg.jpg', 'image_source' => 'assets/frontend_assets/img/products/pt-06.jpg'],
            ['key' => 'product-ingco-cordless-hammer-drill-18v', 'name' => 'Ingco Cordless Hammer Drill 18V', 'category' => 'Hand & Power Tools', 'brand' => 'Ingco', 'unit' => 'Piece',
                'cost' => 450000, 'price' => 540000, 'stock' => 12, 'alert' => 3,
                'description' => 'Two speed hammer drill with charger, two lithium batteries and a carry case.',
                'discount' => ['category' => 'seasonal-offer', 'type' => 'percent', 'value' => 10],
                'image' => 'seed-ingco-cordless-hammer-drill-18v.jpg', 'image_source' => 'assets/frontend_assets/img/products/tl-03.jpg'],
            ['key' => 'product-tolsen-claw-hammer-16oz', 'name' => 'Tolsen Claw Hammer 16oz', 'category' => 'Hand & Power Tools', 'brand' => 'Tolsen', 'unit' => 'Piece',
                'cost' => 24000, 'price' => 32000, 'stock' => 60, 'alert' => 10,
                'description' => 'Drop forged head with a shock absorbing fibreglass handle.',
                'image' => 'seed-tolsen-claw-hammer-16oz.jpg', 'image_source' => 'assets/frontend_assets/img/products/tl-02.jpg'],
            ['key' => 'product-tolsen-wheelbarrow-65l', 'name' => 'Tolsen Wheelbarrow 65L', 'category' => 'Hand & Power Tools', 'brand' => 'Tolsen', 'unit' => 'Piece',
                'cost' => 195000, 'price' => 235000, 'stock' => 18, 'alert' => 5,
                'description' => 'Steel tray, pneumatic tyre and reinforced frame for daily site work.',
                'image' => 'seed-tolsen-wheelbarrow-65l.jpg', 'image_source' => 'assets/frontend_assets/img/products/tl-01.jpg'],
        ]);
    }
}
