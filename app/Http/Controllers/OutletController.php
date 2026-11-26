<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Outlet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OutletController extends Controller
{
    public function index(): View
    {
        $outlets = Outlet::withCount(['users', 'orders'])->get();
        return view('outlets.index', compact('outlets'));
    }

    public function create(): View
    {
        return view('outlets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:outlets,code|max:20',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:10',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'service_charge_percentage' => 'required|numeric|min:0|max:100',
            'is_tax_inclusive' => 'boolean',
            'invoice_prefix' => 'required|string|max:10',
            'receipt_header' => 'nullable|string',
            'receipt_footer' => 'nullable|string',
            'printer_type' => 'required|in:thermal_58mm,thermal_80mm',
            'printer_ip' => 'nullable|string',
        ]);

        $validated['is_tax_inclusive'] = $request->boolean('is_tax_inclusive');
        $outlet = Outlet::create($validated);

        AuditLog::log('outlet.created', Outlet::class, $outlet->id, null, $outlet->toArray());

        return redirect()->route('outlets.index')->with('success', "Cabang '{$outlet->name}' berhasil dibuat.");
    }

    public function edit(Outlet $outlet): View
    {
        return view('outlets.edit', compact('outlet'));
    }

    public function update(Request $request, Outlet $outlet): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => "required|string|max:20|unique:outlets,code,{$outlet->id}",
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:10',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'service_charge_percentage' => 'required|numeric|min:0|max:100',
            'is_tax_inclusive' => 'boolean',
            'invoice_prefix' => 'required|string|max:10',
            'receipt_header' => 'nullable|string',
            'receipt_footer' => 'nullable|string',
            'printer_type' => 'required|in:thermal_58mm,thermal_80mm',
            'printer_ip' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_tax_inclusive'] = $request->boolean('is_tax_inclusive');
        $validated['is_active'] = $request->boolean('is_active');
        $outlet->update($validated);

        AuditLog::log('outlet.updated', Outlet::class, $outlet->id, null, $outlet->toArray());

        return redirect()->route('outlets.index')->with('success', "Cabang '{$outlet->name}' berhasil diperbarui.");
    }
}
