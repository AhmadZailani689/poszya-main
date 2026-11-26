<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function index(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $shifts = Shift::where('outlet_id', $outletId)
            ->with(['user', 'outlet'])
            ->latest('opened_at')
            ->paginate(15);

        return view('shifts.index', compact('shifts'));
    }

    public function show(Shift $shift): View
    {
        $shift->load(['user', 'outlet', 'orders.items', 'cashTransactions.user']);
        $expectedCash = $shift->calculateExpectedCash();

        return view('shifts.show', compact('shift', 'expectedCash'));
    }

    /**
     * Printable Z-Report
     */
    public function printZReport(Shift $shift): View
    {
        $shift->load(['user', 'outlet', 'orders', 'cashTransactions']);
        $expectedCash = $shift->calculateExpectedCash();

        return view('shifts.z_report', compact('shift', 'expectedCash'));
    }
}
