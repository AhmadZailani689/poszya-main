<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'outlet_id',
        'start_cash',
        'end_cash_system',
        'end_cash_actual',
        'variance',
        'notes',
        'opened_at',
        'closed_at',
        'status',
    ];

    protected $casts = [
        'start_cash' => 'decimal:2',
        'end_cash_system' => 'decimal:2',
        'end_cash_actual' => 'decimal:2',
        'variance' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cashTransactions()
    {
        return $this->hasMany(ShiftCashTransaction::class);
    }

    public function calculateExpectedCash(): float
    {
        $cashSales = (float) $this->orders()
            ->where('payment_status', 'paid')
            ->where('payment_method', 'cash')
            ->sum('paid_amount') - (float) $this->orders()
            ->where('payment_status', 'paid')
            ->where('payment_method', 'cash')
            ->sum('change_amount');

        $paidIn = (float) $this->cashTransactions()->where('type', 'paid_in')->sum('amount');
        $paidOut = (float) $this->cashTransactions()->where('type', 'paid_out')->sum('amount');

        return (float) $this->start_cash + $cashSales + $paidIn - $paidOut;
    }
}
