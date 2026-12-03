<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = [
        'admin',
        'supervisor',
        'cashier',
        'warehouse',
    ];

    public const ALL_PERMISSIONS = [
        'manage outlets',
        'manage users',
        'manage products',
        'manage inventory',
        'manage promotions',
        'manage purchase orders',
        'access pos',
        'void order',
        'view reports',
        'manage shifts',
    ];

    public const ROLE_PERMISSIONS = [
        'admin' => self::ALL_PERMISSIONS,
        'supervisor' => self::ALL_PERMISSIONS,
        'cashier' => ['access pos', 'manage shifts'],
        'warehouse' => ['manage inventory', 'manage purchase orders'],
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'outlet_id',
        'role',
        'pin_code',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'pin_code',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function activeShift()
    {
        return $this->hasOne(Shift::class)->where('status', 'open')->latestOfMany();
    }

    public function hasRole(string|array $roles): bool
    {
        return $this->hasAnyRole($roles);
    }

    public function hasAnyRole(string|array $roles): bool
    {
        $roleList = is_array($roles) ? $roles : explode('|', $roles);
        $normalized = array_map(fn ($r) => strtolower(trim((string) $r)), $roleList);

        return in_array(strtolower((string) ($this->role ?? '')), $normalized, true);
    }

    public function hasPermissionTo(string $permission): bool
    {
        $role = strtolower((string) ($this->role ?? ''));
        $allowed = self::ROLE_PERMISSIONS[$role] ?? [];

        return in_array($permission, $allowed, true);
    }

    public function hasAnyPermission(string|array $permissions): bool
    {
        $permList = is_array($permissions) ? $permissions : explode('|', $permissions);
        foreach ($permList as $perm) {
            if ($this->hasPermissionTo(trim((string) $perm))) {
                return true;
            }
        }

        return false;
    }

    public function assignRole(string $role): self
    {
        $this->role = $role;
        if ($this->exists) {
            $this->save();
        }

        return $this;
    }

    public function syncRoles(array|string $roles): self
    {
        $first = is_array($roles) ? ($roles[0] ?? 'cashier') : $roles;

        return $this->assignRole((string) $first);
    }

    /**
     * @return Collection<int, string>
     */
    public function getRoleNames(): Collection
    {
        return collect($this->role ? [$this->role] : []);
    }
}
