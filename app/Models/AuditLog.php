<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'outlet_id',
        'approver_id',
        'action',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public static function log(string $action, ?string $auditableType = null, ?int $auditableId = null, ?array $oldValues = null, ?array $newValues = null, ?int $approverId = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'outlet_id' => auth()->user()?->outlet_id,
            'approver_id' => $approverId,
            'action' => $action,
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
