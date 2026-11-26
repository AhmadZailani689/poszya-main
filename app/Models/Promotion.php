<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'outlet_id',
        'name',
        'code',
        'type',
        'min_purchase',
        'discount_value',
        'max_discount',
        'buy_qty',
        'free_qty',
        'free_product_id',
        'start_time',
        'end_time',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'min_purchase' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function freeProduct()
    {
        return $this->belongsTo(Product::class, 'free_product_id');
    }
}
