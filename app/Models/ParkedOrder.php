<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkedOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'outlet_id',
        'user_id',
        'customer_id',
        'reference_name',
        'cart_data',
    ];

    protected $casts = [
        'cart_data' => 'array',
    ];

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
}
