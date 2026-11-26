<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'unit_id',
        'name',
        'slug',
        'sku',
        'barcode',
        'description',
        'image',
        'cogs',
        'selling_price',
        'has_variant',
        'is_active',
    ];

    protected $casts = [
        'cogs' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'has_variant' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function batches()
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function currentStock(int $outletId, ?int $variantId = null): int
    {
        $query = $this->stocks()->where('outlet_id', $outletId);
        if ($variantId) {
            $query->where('variant_id', $variantId);
        }
        return (int) $query->sum('stock');
    }
}
