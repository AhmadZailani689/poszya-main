<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::withCount('orders');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->filled('tier')) {
            $query->where('tier', $request->tier);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'tier' => 'required|in:Bronze,Silver,Gold,Platinum',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $customer = Customer::create($validated);

        AuditLog::log('customer.created', Customer::class, $customer->id, null, $customer->toArray());

        return redirect()->route('customers.index')->with('success', "Pelanggan '{$customer->name}' berhasil didaftarkan.");
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'tier' => 'required|in:Bronze,Silver,Gold,Platinum',
            'credit_limit' => 'required|numeric|min:0',
            'loyalty_points' => 'required|integer|min:0',
        ]);

        $customer->update($validated);

        AuditLog::log('customer.updated', Customer::class, $customer->id, null, $customer->toArray());

        return redirect()->route('customers.index')->with('success', "Data pelanggan '{$customer->name}' berhasil diperbarui.");
    }

    /**
     * Settle Kasbon / Pay Credit
     */
    public function settleCredit(Request $request, Customer $customer): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = (float) $request->amount;
        $customer->decrement('current_credit', min($customer->current_credit, $amount));

        AuditLog::log('customer.settle_credit', Customer::class, $customer->id, null, [
            'amount_paid' => $amount,
            'remaining_credit' => $customer->fresh()->current_credit,
        ]);

        return back()->with('success', "Pembayaran kasbon sebesar Rp " . number_format($amount, 0, ',', '.') . " berhasil dicatat.");
    }
}
