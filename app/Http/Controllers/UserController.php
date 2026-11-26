<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with(['roles', 'outlet'])->latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $outlets = Outlet::where('is_active', true)->get();
        $roles = Role::all();
        return view('users.create', compact('outlets', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'outlet_id' => 'nullable|exists:outlets,id',
            'role' => 'required|exists:roles,name',
            'pin_code' => 'nullable|string|digits:6',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'outlet_id' => $request->outlet_id,
            'pin_code' => $request->pin_code ? Hash::make($request->pin_code) : null,
            'phone' => $request->phone,
            'is_active' => true,
        ]);

        $user->assignRole($request->role);

        AuditLog::log('user.created', User::class, $user->id, null, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', "Pengguna '{$user->name}' berhasil ditambahkan.");
    }

    public function edit(User $user): View
    {
        $outlets = Outlet::where('is_active', true)->get();
        $roles = Role::all();
        return view('users.edit', compact('user', 'outlets', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|max:255|unique:users,email,{$user->id}",
            'password' => 'nullable|string|min:8|confirmed',
            'outlet_id' => 'nullable|exists:outlets,id',
            'role' => 'required|exists:roles,name',
            'pin_code' => 'nullable|string|digits:6',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'outlet_id' => $request->outlet_id,
            'phone' => $request->phone,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->filled('pin_code')) {
            $data['pin_code'] = Hash::make($request->pin_code);
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        AuditLog::log('user.updated', User::class, $user->id, null, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', "Pengguna '{$user->name}' berhasil diperbarui.");
    }
}
