<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Outlet;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::with('outlet')->latest()->paginate(15);

        return view('promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        $outlets = Outlet::where('is_active', true)->get();

        return view('promotions.create', compact('outlets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => filled($request->input('code')) ? strtoupper(trim((string) $request->input('code'))) : null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|unique:promotions,code|max:50',
            'type' => 'required|in:discount_percent,discount_fixed,buy_x_get_y,happy_hour',
            'outlet_id' => 'nullable|exists:outlets,id',
            'min_purchase' => 'required|numeric|min:0',
            'discount_value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $promo = Promotion::create($validated);

        AuditLog::log('promotion.created', Promotion::class, $promo->id, null, $promo->toArray());

        return redirect()->route('promotions.index')->with('success', "Promosi '{$promo->name}' berhasil dibuat.");
    }

    public function edit(Promotion $promotion): View
    {
        $outlets = Outlet::where('is_active', true)->get();

        return view('promotions.edit', compact('promotion', 'outlets'));
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $request->merge([
            'code' => filled($request->input('code')) ? strtoupper(trim((string) $request->input('code'))) : null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => "nullable|string|max:50|unique:promotions,code,{$promotion->id}",
            'type' => 'required|in:discount_percent,discount_fixed,buy_x_get_y,happy_hour',
            'outlet_id' => 'nullable|exists:outlets,id',
            'min_purchase' => 'required|numeric|min:0',
            'discount_value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $promotion->update($validated);

        AuditLog::log('promotion.updated', Promotion::class, $promotion->id, null, $promotion->toArray());

        return redirect()->route('promotions.index')->with('success', "Promosi '{$promotion->name}' berhasil diperbarui.");
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $promotion->delete();

        return redirect()->route('promotions.index')->with('success', 'Promosi berhasil dihapus.');
    }
}
