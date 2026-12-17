<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Product extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'product_code',
        'product_name',
        'supplier_id',
        'brand_id',
        'branch_id',
        'parent_product_category_id',
        'product_category_id',
        'product_sub_category_id',
        'unit_id',
        'product_created_date',
        'product_expiry_date',
        'product_stock_quantity',
        'product_cost_price',
        'product_selling_price',
        'discount_category_id',
        'discount_type',
        'discount_value',
        'discount_starts_at',
        'discount_ends_at',
        'tax_rate',
        'product_status',
        'product_description',
        'product_stock_alert',
        'product_image',
        'product_image_gallery',
        'product_type',
        'seed_key',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'discount_starts_at' => 'date',
        'discount_ends_at' => 'date',
    ];

    public const DISCOUNT_TYPES = ['percent' => 'Percentage (%)', 'fixed' => 'Fixed amount (UGX)'];

    public function product_category(){
        return $this->belongsTo(ProductCategory::class);
    }

    public function product_sub_category(){
        return $this->belongsTo(ProductSubCategory::class, 'product_sub_category_id');
    }

    public function parent_product_category(){
        return $this->belongsTo(ParentProductCategory::class);
    }

    public function branch(){
        return $this->belongsTo(Branch::class);
    }

    public function brand(){
        return $this->belongsTo(Brand::class);
    }

    public function unit(){
        return $this->belongsTo(Unit::class);
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }

    public function product_images(){
        return $this->hasMany(ProductImage::class);
    }

    public function product_stock_reconciliations(){
        return $this->hasMany(ProductStockReconciliation::class);
    }

    public function product_variants(){
        return $this->hasMany(ProductVariant::class);
    }

    public function product_prices(){
        return $this->hasMany(ProductPrice::class);
    }

    /**
     * Check if product has variants
     */
    public function hasVariants()
    {
        return $this->product_variants()->count() > 0;
    }

    /**
     * Check if product has price-type-specific prices
     */
    public function hasPriceTypes()
    {
        return $this->product_prices()->count() > 0;
    }

    /**
     * Get total stock quantity (sum of all variants or product stock)
     */
    public function getTotalStockQuantityAttribute()
    {
        if ($this->hasVariants()) {
            return $this->product_variants()->sum('stock_quantity');
        }
        return $this->product_stock_quantity ?? 0;
    }

    /** Products the online shop lists and takes orders for: active, with a price, and not a service. */
    public function scopeSellableOnline($query)
    {
        return $query->where('product_status', 1)
            ->where(fn ($q) => $q->whereNull('product_type')->orWhere('product_type', '!=', 'service'))
            ->whereNotNull('product_selling_price');
    }

    /* ---------------- Discounts ---------------- */

    public function discountCategory()
    {
        return $this->belongsTo(DiscountCategory::class, 'discount_category_id');
    }

    /** Products that carry a discount (running, upcoming or ended). */
    public function scopeWithDiscount($query)
    {
        return $query->whereNotNull('discount_type')->where('discount_value', '>', 0);
    }

    /** Products whose discount applies today. */
    public function scopeDiscountRunning($query)
    {
        $today = now()->toDateString();

        return $query->withDiscount()
            ->where(fn ($q) => $q->whereNull('discount_starts_at')->orWhereDate('discount_starts_at', '<=', $today))
            ->where(fn ($q) => $q->whereNull('discount_ends_at')->orWhereDate('discount_ends_at', '>=', $today));
    }

    public function hasDiscount(): bool
    {
        return in_array($this->discount_type, array_keys(self::DISCOUNT_TYPES), true) && (int) $this->discount_value > 0;
    }

    /** running | scheduled | ended | none */
    public function getDiscountStatusAttribute(): string
    {
        if (! $this->hasDiscount()) {
            return 'none';
        }
        $today = now()->startOfDay();
        if ($this->discount_starts_at && $this->discount_starts_at->gt($today)) {
            return 'scheduled';
        }
        if ($this->discount_ends_at && $this->discount_ends_at->lt($today)) {
            return 'ended';
        }

        return 'running';
    }

    public function discountIsRunning(): bool
    {
        return $this->discount_status === 'running';
    }

    /** Amount taken off the selling price (whole UGX, never more than the price). */
    public function getDiscountAmountAttribute(): int
    {
        $price = (int) $this->product_selling_price;
        if (! $this->hasDiscount() || $price <= 0) {
            return 0;
        }
        $off = $this->discount_type === 'percent'
            ? (int) round($price * min(100, (int) $this->discount_value) / 100)
            : (int) $this->discount_value;

        return min($price, $off);
    }

    /** Selling price after the discount, when the discount is running today. */
    public function getEffectivePriceAttribute(): int
    {
        $price = (int) $this->product_selling_price;

        return $this->discountIsRunning() ? $price - $this->discount_amount : $price;
    }

    public function getDiscountLabelAttribute(): ?string
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        return $this->discount_type === 'percent'
            ? (int) $this->discount_value.'% off'
            : 'UGX '.number_format((int) $this->discount_value).' off';
    }
}
