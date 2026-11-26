<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'variant_id',
        'outlet_id',
        'batch_number',
        'expired_date',
        'qty_received',
        'qty_remaining',
        'buy_price',
    ];

    protected $casts = [
        'expired_date' => 'date',
        'buy_price' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
}
