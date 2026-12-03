<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;
        $outlet = Outlet::findOrFail($outletId);

        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        // Today's metrics
        $todayOrders = Order::where('outlet_id', $outletId)
            ->whereDate('created_at', $today)
            ->where('payment_status', 'paid');

        $todayRevenue = (float) $todayOrders->sum('total');
        $todayOrderCount = $todayOrders->count();

        // Calculate Today's Profit (Revenue - Total COGS)
        $todayOrderIds = Order::where('outlet_id', $outletId)
            ->whereDate('created_at', $today)
            ->where('payment_status', 'paid')
            ->pluck('id');

        $todayCogs = (float) OrderItem::whereIn('order_id', $todayOrderIds)
            ->selectRaw('SUM(cogs * qty) as total_cogs')
            ->value('total_cogs') ?? 0;

        $todayGrossProfit = $todayRevenue - $todayCogs;

        // Month's metrics
        $monthOrders = Order::where('outlet_id', $outletId)
            ->where('created_at', '>=', $thisMonth)
            ->where('payment_status', 'paid');
        $monthRevenue = (float) $monthOrders->sum('total');

        // Low stock count (exclude ghost parent rows for variant products)
        $lowStockCount = ProductStock::where('outlet_id', $outletId)
            ->where(function ($q) {
                $q->whereNotNull('variant_id')
                    ->orWhereHas('product', fn ($p) => $p->where('has_variant', false));
            })
            ->whereRaw('stock <= min_stock')
            ->count();

        // Active shift
        $activeShift = Shift::where('outlet_id', $outletId)
            ->where('status', 'open')
            ->with('user')
            ->latest()
            ->first();

        // Top Selling Products
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(total_price) as total_revenue'))
            ->whereHas('order', function ($q) use ($outletId) {
                $q->where('outlet_id', $outletId)->where('payment_status', 'paid');
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->take(5)
            ->get();

        // Dead Stock Products (Products with stock > 0 but zero sales in last 30 days)
        $soldProductIds = OrderItem::whereHas('order', function ($q) use ($outletId) {
            $q->where('outlet_id', $outletId)
                ->where('payment_status', 'paid')
                ->where('created_at', '>=', Carbon::now()->subDays(30));
        })->pluck('product_id')->unique();

        $deadStockProducts = Product::whereNotIn('id', $soldProductIds)
            ->whereHas('stocks', function ($q) use ($outletId) {
                $q->where('outlet_id', $outletId)->where('stock', '>', 0);
            })
            ->with(['stocks' => function ($q) use ($outletId) {
                $q->where('outlet_id', $outletId);
            }])
            ->take(5)
            ->get();

        // Payment Method Breakdown
        $paymentMethods = Order::where('outlet_id', $outletId)
            ->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', Carbon::today()->subDays(7))
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as amount'))
            ->groupBy('payment_method')
            ->get();

        // Recent Orders
        $recentOrders = Order::where('outlet_id', $outletId)
            ->where('payment_status', '!=', 'parked')
            ->with(['customer', 'user'])
            ->latest()
            ->take(8)
            ->get();

        // 7-day Sales Trend
        $salesTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayRevenue = (float) Order::where('outlet_id', $outletId)
                ->whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('total');

            $salesTrend[] = [
                'date' => $date->format('d M'),
                'revenue' => $dayRevenue,
            ];
        }

        return view('dashboard', compact(
            'outlet',
            'todayRevenue',
            'todayOrderCount',
            'todayGrossProfit',
            'monthRevenue',
            'lowStockCount',
            'activeShift',
            'topProducts',
            'deadStockProducts',
            'paymentMethods',
            'recentOrders',
            'salesTrend'
        ));
    }
}
