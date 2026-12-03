<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\PurchaseOrder;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Payment method display metadata.
     *
     * @var array<string, array{label: string, badge: string, icon: string}>
     */
    private const PAYMENT_METHODS = [
        'cash' => ['label' => 'Tunai (Cash)', 'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 'icon' => 'fa-money-bill-wave'],
        'qris' => ['label' => 'QRIS', 'badge' => 'bg-sky-100 text-sky-800 border-sky-200', 'icon' => 'fa-qrcode'],
        'debit' => ['label' => 'Kartu EDC / Debit', 'badge' => 'bg-indigo-100 text-indigo-800 border-indigo-200', 'icon' => 'fa-credit-card'],
        'transfer' => ['label' => 'Transfer Bank', 'badge' => 'bg-cyan-100 text-cyan-800 border-cyan-200', 'icon' => 'fa-building-columns'],
        'split' => ['label' => 'Pembayaran Split', 'badge' => 'bg-violet-100 text-violet-800 border-violet-200', 'icon' => 'fa-code-branch'],
    ];

    /**
     * Display monthly sales & bookkeeping report for Admin and Supervisor.
     */
    public function monthly(Request $request): View
    {
        $filters = $this->resolveFilters($request);
        $outlets = Outlet::where('is_active', true)->orderBy('name')->get();

        $paidBaseQuery = $this->buildOrderQuery($filters, forceStatus: 'paid');
        $paidOrders = (clone $paidBaseQuery)
            ->with(['items.product.category', 'items.variant'])
            ->get();

        $summary = $this->buildSummary($paidOrders, $filters);
        $paymentBreakdown = $this->buildPaymentBreakdown($paidOrders);
        $dailyRecap = $this->buildDailyRecap($paidOrders);
        $itemBreakdown = $this->buildItemBreakdown($paidOrders);

        $ledgerQuery = $this->buildOrderQuery($filters);
        $orders = $ledgerQuery
            ->with(['user', 'customer', 'outlet', 'items.product', 'items.variant'])
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('reports.monthly', [
            'filters' => $filters,
            'outlets' => $outlets,
            'paymentMethodsMeta' => self::PAYMENT_METHODS,
            'summary' => $summary,
            'paymentBreakdown' => $paymentBreakdown,
            'dailyRecap' => $dailyRecap,
            'itemBreakdown' => $itemBreakdown,
            'orders' => $orders,
        ]);
    }

    /**
     * Export filtered monthly bookkeeping ledger to CSV (Excel-compatible UTF-8 BOM).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->resolveFilters($request);
        $orders = $this->buildOrderQuery($filters)
            ->with(['user', 'customer', 'outlet', 'items.product', 'items.variant'])
            ->orderBy('created_at')
            ->get();

        $filename = 'pembukuan-bulanan-'.$filters['month'].'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel parses Indonesian characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Tanggal',
                'No Invoice',
                'Cabang',
                'Kasir',
                'Pelanggan',
                'Daftar Barang',
                'Metode Bayar',
                'Keterangan / Referensi',
                'Subtotal',
                'Diskon',
                'Pajak PPN',
                'Total Bayar',
                'Status',
            ]);

            foreach ($orders as $order) {
                $notes = array_filter([
                    $order->payment_reference ? 'Ref: '.$order->payment_reference : null,
                    $order->discount_type ?: null,
                    $order->void_reason ? 'Void: '.$order->void_reason : null,
                    $order->notes ?: null,
                ]);

                $itemsSummary = $order->items->map(function ($item): string {
                    $name = $item->product?->name ?? 'Produk';
                    $variant = $item->variant ? ' ('.$item->variant->name.')' : '';

                    return $item->qty.'x '.$name.$variant;
                })->implode('; ');

                fputcsv($handle, [
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->invoice_number,
                    $order->outlet?->name ?? '-',
                    $order->user?->name ?? '-',
                    $order->customer?->name ?? 'Umum',
                    $itemsSummary ?: '-',
                    $this->formatPaymentMethodLabel($order->payment_method),
                    implode(' | ', $notes) ?: '-',
                    (float) $order->subtotal,
                    (float) $order->discount_amount + (float) $order->loyalty_discount_amount,
                    (float) $order->tax_amount,
                    (float) $order->total,
                    strtoupper($order->payment_status),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{month: string, start: Carbon, end: Carbon, outlet_id: int|null, payment_method: string, status: string}
     */
    private function resolveFilters(Request $request): array
    {
        $monthInput = (string) $request->input('month', Carbon::now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $monthInput)) {
            $monthInput = Carbon::now()->format('Y-m');
        }

        $start = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $outletParam = $request->input('outlet_id');
        $outletId = ($outletParam !== null && $outletParam !== '' && $outletParam !== 'all')
            ? (int) $outletParam
            : null;

        $paymentMethod = (string) $request->input('payment_method', 'all');
        $status = (string) $request->input('status', 'paid');
        if (! in_array($status, ['paid', 'void', 'all'], true)) {
            $status = 'paid';
        }

        return [
            'month' => $start->format('Y-m'),
            'start' => $start,
            'end' => $end,
            'outlet_id' => $outletId,
            'payment_method' => $paymentMethod,
            'status' => $status,
        ];
    }

    /**
     * @param  array{month: string, start: Carbon, end: Carbon, outlet_id: int|null, payment_method: string, status: string}  $filters
     */
    private function buildOrderQuery(array $filters, ?string $forceStatus = null)
    {
        $status = $forceStatus ?? $filters['status'];

        $query = Order::query()
            ->where('payment_status', '!=', 'parked')
            ->whereBetween('created_at', [$filters['start'], $filters['end']]);

        if ($filters['outlet_id']) {
            $query->where('outlet_id', $filters['outlet_id']);
        }

        if ($filters['payment_method'] !== 'all' && $filters['payment_method'] !== '') {
            $query->where('payment_method', $filters['payment_method']);
        }

        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }

        return $query;
    }

    /**
     * @param  Collection<int, Order>  $paidOrders
     * @param  array{month: string, start: Carbon, end: Carbon, outlet_id: int|null, payment_method: string, status: string}  $filters
     * @return array<string, float|int>
     */
    private function buildSummary(Collection $paidOrders, array $filters): array
    {
        $paidOrderIds = $paidOrders->pluck('id');
        $totalRevenue = (float) $paidOrders->sum('total');
        $totalSubtotal = (float) $paidOrders->sum('subtotal');
        $totalDiscount = (float) $paidOrders->sum('discount_amount') + (float) $paidOrders->sum('loyalty_discount_amount');
        $totalTax = (float) $paidOrders->sum('tax_amount');
        $totalService = (float) $paidOrders->sum('service_charge_amount');

        $totalCogs = $paidOrderIds->isNotEmpty()
            ? (float) OrderItem::whereIn('order_id', $paidOrderIds)
                ->selectRaw('SUM(cogs * qty) as total_cogs')
                ->value('total_cogs')
            : 0.0;

        $grossProfit = max(0, ($totalSubtotal - $totalDiscount) - $totalCogs);

        $poQuery = PurchaseOrder::where('status', 'received')
            ->whereBetween('received_at', [$filters['start'], $filters['end']]);
        if ($filters['outlet_id']) {
            $poQuery->where('outlet_id', $filters['outlet_id']);
        }
        $totalPurchasing = (float) $poQuery->sum('total_amount');

        $shiftQuery = Shift::whereBetween('opened_at', [$filters['start'], $filters['end']]);
        if ($filters['outlet_id']) {
            $shiftQuery->where('outlet_id', $filters['outlet_id']);
        }
        $shifts = $shiftQuery->get();
        $totalPaidIn = (float) $shifts->sum(fn (Shift $shift): float => $shift->totalCashByType('paid_in'));
        $totalPaidOut = (float) $shifts->sum(fn (Shift $shift): float => $shift->totalCashByType('paid_out'));

        $voidCount = Order::query()
            ->where('payment_status', 'void')
            ->whereBetween('created_at', [$filters['start'], $filters['end']])
            ->when($filters['outlet_id'], fn ($q) => $q->where('outlet_id', $filters['outlet_id']))
            ->count();

        $totalItemsSold = (int) $paidOrders->sum(fn (Order $order): int => (int) $order->items->sum('qty'));

        return [
            'transaction_count' => $paidOrders->count(),
            'total_items_sold' => $totalItemsSold,
            'void_count' => $voidCount,
            'total_revenue' => $totalRevenue,
            'total_subtotal' => $totalSubtotal,
            'total_discount' => $totalDiscount,
            'total_tax' => $totalTax,
            'total_service' => $totalService,
            'total_cogs' => $totalCogs,
            'gross_profit' => $grossProfit,
            'total_purchasing' => $totalPurchasing,
            'total_paid_in' => $totalPaidIn,
            'total_paid_out' => $totalPaidOut,
            'net_cashflow' => $totalRevenue + $totalPaidIn - $totalPurchasing - $totalPaidOut,
        ];
    }

    /**
     * @param  Collection<int, Order>  $paidOrders
     * @return Collection<int, array<string, mixed>>
     */
    private function buildPaymentBreakdown(Collection $paidOrders): Collection
    {
        $grandTotal = max(1.0, (float) $paidOrders->sum('total'));

        $grouped = $paidOrders->groupBy(fn (Order $order): string => strtolower((string) ($order->payment_method ?: 'cash')));

        $rows = collect();
        foreach (self::PAYMENT_METHODS as $key => $meta) {
            $group = $grouped->get($key, collect());
            $amount = (float) $group->sum('total');
            $count = $group->count();

            $rows->push([
                'method' => $key,
                'label' => $meta['label'],
                'badge' => $meta['badge'],
                'icon' => $meta['icon'],
                'count' => $count,
                'amount' => $amount,
                'percentage' => $paidOrders->isNotEmpty() ? round(($amount / $grandTotal) * 100, 1) : 0.0,
            ]);
        }

        // Include any custom payment method not in default list
        foreach ($grouped as $key => $group) {
            if (! array_key_exists($key, self::PAYMENT_METHODS)) {
                $amount = (float) $group->sum('total');
                $rows->push([
                    'method' => $key,
                    'label' => strtoupper($key),
                    'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                    'icon' => 'fa-wallet',
                    'count' => $group->count(),
                    'amount' => $amount,
                    'percentage' => $paidOrders->isNotEmpty() ? round(($amount / $grandTotal) * 100, 1) : 0.0,
                ]);
            }
        }

        return $rows;
    }

    /**
     * @param  Collection<int, Order>  $paidOrders
     * @return Collection<int, array<string, mixed>>
     */
    private function buildDailyRecap(Collection $paidOrders): Collection
    {
        return $paidOrders
            ->groupBy(fn (Order $order): string => $order->created_at->format('Y-m-d'))
            ->sortKeysDesc()
            ->map(function (Collection $dayOrders, string $date): array {
                $cash = (float) $dayOrders->where('payment_method', 'cash')->sum('total');
                $qris = (float) $dayOrders->where('payment_method', 'qris')->sum('total');
                $other = (float) $dayOrders->whereNotIn('payment_method', ['cash', 'qris'])->sum('total');

                return [
                    'date' => Carbon::parse($date)->translatedFormat('d M Y'),
                    'count' => $dayOrders->count(),
                    'cash' => $cash,
                    'qris' => $qris,
                    'other' => $other,
                    'discount' => (float) $dayOrders->sum('discount_amount') + (float) $dayOrders->sum('loyalty_discount_amount'),
                    'tax' => (float) $dayOrders->sum('tax_amount'),
                    'total' => (float) $dayOrders->sum('total'),
                ];
            })
            ->values();
    }

    /**
     * Summarize transacted products & variants for the selected month.
     *
     * @param  Collection<int, Order>  $orders
     * @return Collection<int, array<string, mixed>>
     */
    private function buildItemBreakdown(Collection $orders): Collection
    {
        $buckets = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $key = $item->product_id.'-'.($item->variant_id ?? 0);
                if (! isset($buckets[$key])) {
                    $product = $item->product;
                    $variant = $item->variant;
                    $buckets[$key] = [
                        'product_name' => $product?->name ?? 'Produk Terhapus',
                        'variant_name' => $variant?->name,
                        'sku' => $variant?->sku ?? $product?->sku ?? '-',
                        'category' => $product?->category?->name ?? '-',
                        'unit' => $product?->unit ?? 'pcs',
                        'qty_sold' => 0,
                        'transaction_count' => 0,
                        'order_ids' => [],
                        'total_revenue' => 0.0,
                        'total_cogs' => 0.0,
                        'cash_qty' => 0,
                        'qris_qty' => 0,
                        'other_qty' => 0,
                    ];
                }

                $qty = (int) $item->qty;
                $buckets[$key]['qty_sold'] += $qty;
                $buckets[$key]['total_revenue'] += (float) $item->total_price;
                $buckets[$key]['total_cogs'] += (float) $item->cogs * $qty;
                $buckets[$key]['order_ids'][$order->id] = true;

                $method = strtolower((string) $order->payment_method);
                if ($method === 'cash') {
                    $buckets[$key]['cash_qty'] += $qty;
                } elseif ($method === 'qris') {
                    $buckets[$key]['qris_qty'] += $qty;
                } else {
                    $buckets[$key]['other_qty'] += $qty;
                }
            }
        }

        return collect($buckets)
            ->map(function (array $row): array {
                $row['transaction_count'] = count($row['order_ids']);
                $row['gross_profit'] = max(0, $row['total_revenue'] - $row['total_cogs']);
                unset($row['order_ids']);

                return $row;
            })
            ->sortByDesc('qty_sold')
            ->values();
    }

    private function formatPaymentMethodLabel(?string $method): string
    {
        $key = strtolower((string) ($method ?? 'cash'));

        return self::PAYMENT_METHODS[$key]['label'] ?? strtoupper($key);
    }
}
