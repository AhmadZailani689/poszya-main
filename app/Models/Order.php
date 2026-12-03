<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'invoice_number',
        'outlet_id',
        'user_id',
        'customer_id',
        'shift_id',
        'subtotal',
        'discount_amount',
        'discount_type',
        'tax_amount',
        'service_charge_amount',
        'loyalty_points_redeemed',
        'loyalty_discount_amount',
        'total',
        'paid_amount',
        'change_amount',
        'payment_method',
        'payment_status',
        'payment_reference',
        'split_payments',
        'void_reason',
        'void_by_user_id',
        'notes',
        'reference_name',
        'cart_data',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'service_charge_amount' => 'decimal:2',
        'loyalty_discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'split_payments' => 'array',
        'cart_data' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->uuid)) {
                $order->uuid = (string) Str::uuid();
            }
        });
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function voidedBy()
    {
        return $this->belongsTo(User::class, 'void_by_user_id');
    }
}
