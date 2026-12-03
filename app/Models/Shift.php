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
        'cash_transactions',
        'opened_at',
        'closed_at',
        'status',
    ];

    protected $casts = [
        'start_cash' => 'decimal:2',
        'end_cash_system' => 'decimal:2',
        'end_cash_actual' => 'decimal:2',
        'variance' => 'decimal:2',
        'cash_transactions' => 'array',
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

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getCashTransactionsList(): array
    {
        return is_array($this->cash_transactions) ? $this->cash_transactions : [];
    }

    /**
     * @return array<string, mixed>
     */
    public function recordCashTransaction(int $userId, string $userName, string $type, float $amount, string $reason): array
    {
        $list = $this->getCashTransactionsList();
        $entry = [
            'id' => uniqid('trx_', true),
            'user_id' => $userId,
            'user_name' => $userName,
            'type' => $type,
            'amount' => $amount,
            'reason' => $reason,
            'created_at' => now()->toDateTimeString(),
        ];

        $list[] = $entry;
        $this->cash_transactions = $list;
        $this->save();

        return $entry;
    }

    public function totalCashByType(string $type): float
    {
        return (float) collect($this->getCashTransactionsList())
            ->where('type', $type)
            ->sum('amount');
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

        $paidIn = $this->totalCashByType('paid_in');
        $paidOut = $this->totalCashByType('paid_out');

        return (float) $this->start_cash + $cashSales + $paidIn - $paidOut;
    }
}
