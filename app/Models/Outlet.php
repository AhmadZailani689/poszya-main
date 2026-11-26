<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'currency',
        'timezone',
        'tax_percentage',
        'service_charge_percentage',
        'is_tax_inclusive',
        'invoice_prefix',
        'receipt_header',
        'receipt_footer',
        'printer_type',
        'printer_ip',
        'is_active',
    ];

    protected $casts = [
        'tax_percentage' => 'decimal:2',
        'service_charge_percentage' => 'decimal:2',
        'is_tax_inclusive' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }
}
