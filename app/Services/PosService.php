<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PosService
{
    /**
     * Process checkout with database transactions and FEFO stock deduction
     */
    public function checkout(array $data, User $user): Order
    {
        return DB::transaction(function () use ($data, $user) {
            $outletId = $user->outlet_id ?? $data['outlet_id'] ?? Outlet::first()->id;
            $outlet = Outlet::findOrFail($outletId);

            // 1. Verify Active Shift
            $shift = Shift::where('user_id', $user->id)
                ->where('outlet_id', $outletId)
                ->where('status', 'open')
                ->latest()
                ->first();

            if (! $shift) {
                throw new Exception('Anda harus membuka shift kasir terlebih dahulu sebelum memproses transaksi.');
            }

            $itemsData = $data['items'] ?? [];
            if (empty($itemsData)) {
                throw new Exception('Keranjang belanja kosong.');
            }

            // Customer
            $customerId = $data['customer_id'] ?? null;
            $customer = $customerId ? Customer::find($customerId) : null;

            // 2. Validate Items & Deduct Stocks (FEFO)
            $subtotal = 0;
            $orderItems = [];

            foreach ($itemsData as $item) {
                $productId = $item['product_id'];
                $variantId = $item['variant_id'] ?? null;
                $qty = (int) $item['qty'];

                if ($qty <= 0) {
                    continue;
                }

                // Lock product & stock rows for update
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                $variant = $variantId ? ProductVariant::where('id', $variantId)->lockForUpdate()->first() : null;

                $stockRow = ProductStock::where('product_id', $productId)
                    ->where('variant_id', $variantId)
                    ->where('outlet_id', $outletId)
                    ->lockForUpdate()
                    ->first();

                $currentStock = $stockRow ? $stockRow->stock : 0;
                if ($currentStock < $qty) {
                    $itemName = $product->name.($variant ? ' ('.$variant->name.')' : '');
                    throw new Exception("Stok untuk {$itemName} tidak mencukupi (Tersedia: {$currentStock}, Diminta: {$qty}).");
                }

                // Deduct from product_stocks
                $stockBefore = $stockRow->stock;
                $stockRow->decrement('stock', $qty);
                $stockAfter = $stockRow->fresh()->stock;

                // Deduct from Batches using FEFO (First Expired, First Out)
                $batches = ProductBatch::where('product_id', $productId)
                    ->where('variant_id', $variantId)
                    ->where('outlet_id', $outletId)
                    ->where('qty_remaining', '>', 0)
                    ->orderByRaw('expired_date IS NULL, expired_date ASC')
                    ->lockForUpdate()
                    ->get();

                $qtyNeeded = $qty;
                foreach ($batches as $batch) {
                    if ($qtyNeeded <= 0) {
                        break;
                    }

                    $deduct = min($batch->qty_remaining, $qtyNeeded);
                    $batch->decrement('qty_remaining', $deduct);
                    $qtyNeeded -= $deduct;
                }

                // Calculate pricing
                $unitPrice = $product->selling_price + ($variant ? $variant->additional_price : 0);
                $cogs = $variant ? $variant->cogs : $product->cogs;
                $itemDiscount = (float) ($item['discount_amount'] ?? 0);
                $itemTotal = ($unitPrice * $qty) - $itemDiscount;

                $subtotal += $itemTotal;

                $orderItems[] = [
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'qty' => $qty,
                    'cogs' => $cogs,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $itemDiscount,
                    'total_price' => max(0, $itemTotal),
                    'notes' => $item['notes'] ?? null,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                ];
            }

            // 3. Discount & Promo Calculations
            $discountAmount = 0;
            $discountType = null;

            $promoCodeInput = isset($data['promo_code']) ? strtoupper(trim((string) $data['promo_code'])) : '';
            $promoIdInput = ! empty($data['promo_id']) ? (int) $data['promo_id'] : null;

            if ($promoIdInput || $promoCodeInput !== '') {
                $now = Carbon::now();
                $today = $now->toDateString();
                $currentTime = $now->format('H:i:s');

                $promoQuery = Promotion::where('is_active', true)
                    ->where(function ($q) use ($outletId) {
                        $q->whereNull('outlet_id')->orWhere('outlet_id', $outletId);
                    })
                    ->where(function ($q) use ($today) {
                        $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
                    })
                    ->where(function ($q) use ($today) {
                        $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
                    });

                if ($promoIdInput) {
                    $promoQuery->where('id', $promoIdInput);
                } else {
                    $promoQuery->whereRaw('UPPER(TRIM(code)) = ?', [$promoCodeInput]);
                }

                $promo = $promoQuery->first();

                if (! $promo) {
                    $label = $promoCodeInput !== '' ? $promoCodeInput : '#'.$promoIdInput;
                    throw new Exception("Kode promo '{$label}' tidak ditemukan, nonaktif, atau sudah kedaluwarsa.");
                }

                $withinTimeWindow = (! $promo->start_time || $currentTime >= $promo->start_time)
                    && (! $promo->end_time || $currentTime <= $promo->end_time);

                if (! $withinTimeWindow) {
                    throw new Exception("Promo '{$promo->name}' hanya berlaku pada jam {$promo->start_time} - {$promo->end_time}.");
                }

                if ($subtotal < (float) $promo->min_purchase) {
                    $minFormatted = number_format((float) $promo->min_purchase, 0, ',', '.');
                    throw new Exception("Minimal belanja untuk promo '{$promo->name}' adalah Rp {$minFormatted}.");
                }

                if ($promo->type === 'discount_percent' || $promo->type === 'happy_hour') {
                    $discountAmount = round(($subtotal * (float) $promo->discount_value) / 100, 2);
                    if ($promo->max_discount) {
                        $discountAmount = min($discountAmount, (float) $promo->max_discount);
                    }
                } elseif ($promo->type === 'discount_fixed') {
                    $discountAmount = min($subtotal, (float) $promo->discount_value);
                } elseif ($promo->type === 'buy_x_get_y' && $promo->buy_qty > 0 && $promo->free_qty > 0) {
                    $totalQty = collect($orderItems)->sum('qty');
                    if ($totalQty >= ($promo->buy_qty + $promo->free_qty)) {
                        $cheapestUnitPrice = collect($orderItems)->min('unit_price') ?? 0;
                        $discountAmount = round(min($subtotal, $cheapestUnitPrice * $promo->free_qty), 2);
                    }
                }

                if ($discountAmount <= 0) {
                    throw new Exception("Promo '{$promo->name}' belum memenuhi syarat untuk item di keranjang.");
                }

                $discountType = $promo->code
                    ? 'Voucher: '.strtoupper(trim($promo->code))
                    : 'Promo: '.$promo->name;
            } elseif (! empty($data['manual_discount_amount'])) {
                $discountAmount = min($subtotal, (float) $data['manual_discount_amount']);
                $discountType = 'Manual Discount';
            }

            // 4. Loyalty Points Redemption
            $loyaltyPointsRedeemed = (int) ($data['loyalty_points_redeemed'] ?? 0);
            $loyaltyDiscountAmount = 0;

            if ($customer && $loyaltyPointsRedeemed > 0) {
                if ($customer->loyalty_points < $loyaltyPointsRedeemed) {
                    throw new Exception("Poin loyalty pelanggan tidak mencukupi (Tersedia: {$customer->loyalty_points}).");
                }
                // Rate: 1 point = Rp 100
                $loyaltyDiscountAmount = min($subtotal - $discountAmount, $loyaltyPointsRedeemed * 100);
                $customer->decrement('loyalty_points', $loyaltyPointsRedeemed);
            }

            $taxableAmount = max(0, $subtotal - $discountAmount - $loyaltyDiscountAmount);

            // 5. Service Charge & Tax
            $serviceChargeAmount = 0;
            if ($outlet->service_charge_percentage > 0) {
                $serviceChargeAmount = round(($taxableAmount * $outlet->service_charge_percentage) / 100, 2);
            }

            $taxAmount = 0;
            if ($outlet->tax_percentage > 0) {
                if ($outlet->is_tax_inclusive) {
                    // Inclusive tax: Tax is included in price
                    $taxAmount = round($taxableAmount - ($taxableAmount / (1 + ($outlet->tax_percentage / 100))), 2);
                    $grandTotal = $taxableAmount + $serviceChargeAmount;
                } else {
                    // Exclusive tax: Tax is added on top
                    $taxAmount = round(($taxableAmount * $outlet->tax_percentage) / 100, 2);
                    $grandTotal = $taxableAmount + $serviceChargeAmount + $taxAmount;
                }
            } else {
                $grandTotal = $taxableAmount + $serviceChargeAmount;
            }

            // Rounding adjustment
            $grandTotal = round($grandTotal);

            // 6. Payment Handling
            $paymentMethod = $data['payment_method'] ?? 'cash';
            $paidAmount = (float) ($data['paid_amount'] ?? $grandTotal);
            $changeAmount = 0;

            if ($paymentMethod === 'cash') {
                if ($paidAmount < $grandTotal) {
                    throw new Exception('Nominal uang tunai yang dibayarkan kurang.');
                }
                $changeAmount = $paidAmount - $grandTotal;
            } elseif ($paymentMethod === 'kasbon') {
                if (! $customer) {
                    throw new Exception('Metode kasbon memerlukan pemilihan data pelanggan / member.');
                }
                $newCredit = $customer->current_credit + $grandTotal;
                if ($newCredit > $customer->credit_limit) {
                    $availableLimit = max(0, $customer->credit_limit - $customer->current_credit);
                    throw new Exception('Transaksi melebihi limit kasbon member. Sisa limit: Rp '.number_format($availableLimit, 0, ',', '.'));
                }
                $customer->increment('current_credit', $grandTotal);
                $paidAmount = $grandTotal;
            } else {
                $paidAmount = $grandTotal;
            }

            // 7. Generate Invoice Number
            $datePrefix = date('Ymd');
            $countToday = Order::where('outlet_id', $outletId)
                ->whereDate('created_at', Carbon::today())
                ->count() + 1;
            $invoiceNumber = sprintf('%s-%s-%04d', $outlet->invoice_prefix, $datePrefix, $countToday);

            // 8. Create Order
            $order = Order::create([
                'uuid' => (string) Str::uuid(),
                'invoice_number' => $invoiceNumber,
                'outlet_id' => $outletId,
                'user_id' => $user->id,
                'customer_id' => $customerId,
                'shift_id' => $shift->id,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'discount_type' => $discountType,
                'tax_amount' => $taxAmount,
                'service_charge_amount' => $serviceChargeAmount,
                'loyalty_points_redeemed' => $loyaltyPointsRedeemed,
                'loyalty_discount_amount' => $loyaltyDiscountAmount,
                'total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $paymentMethod,
                'payment_status' => 'paid',
                'notes' => $data['notes'] ?? null,
            ]);

            // 9. Create Order Items & Inventory Movements
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'qty' => $item['qty'],
                    'cogs' => $item['cogs'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => $item['discount_amount'],
                    'total_price' => $item['total_price'],
                    'notes' => $item['notes'],
                ]);

                InventoryMovement::create([
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'outlet_id' => $outletId,
                    'type' => 'out_sale',
                    'reference_number' => $order->invoice_number,
                    'quantity' => -$item['qty'],
                    'stock_before' => $item['stock_before'],
                    'stock_after' => $item['stock_after'],
                    'user_id' => $user->id,
                    'notes' => 'Penjualan POS '.$order->invoice_number,
                ]);
            }

            // 10. Record Order Payments (supports split payments)
            if ($paymentMethod === 'split') {
                $splitPayments = $data['split_payments'] ?? [];
                $splitTotal = collect($splitPayments)->sum(fn ($s) => (float) ($s['amount'] ?? 0));
                if (empty($splitPayments) || $splitTotal < $grandTotal) {
                    throw new Exception('Total pembayaran split kurang dari grand total.');
                }
                foreach ($splitPayments as $split) {
                    OrderPayment::create([
                        'order_id' => $order->id,
                        'payment_method' => $split['method'],
                        'amount' => $split['amount'],
                        'reference_number' => $split['reference'] ?? null,
                    ]);
                }
            } else {
                OrderPayment::create([
                    'order_id' => $order->id,
                    'payment_method' => $paymentMethod,
                    'amount' => $grandTotal,
                    'reference_number' => $data['payment_reference'] ?? null,
                ]);
            }

            // 11. Award Loyalty Points (1 point per Rp 10.000)
            if ($customer && $grandTotal >= 10000) {
                $earnedPoints = intdiv((int) $grandTotal, 10000);
                $customer->increment('loyalty_points', $earnedPoints);
            }

            AuditLog::log('order.created', Order::class, $order->id, null, [
                'invoice_number' => $order->invoice_number,
                'total' => $order->total,
                'payment_method' => $order->payment_method,
            ]);

            return $order->load(['items.product', 'items.variant', 'outlet', 'user', 'customer']);
        });
    }

    /**
     * Process Void / Refund with Supervisor PIN Authorization
     */
    public function voidOrder(int $orderId, string $supervisorPin, string $reason, User $currentUser): Order
    {
        return DB::transaction(function () use ($orderId, $supervisorPin, $reason, $currentUser) {
            $order = Order::with(['items', 'customer'])->lockForUpdate()->findOrFail($orderId);

            if (in_array($order->payment_status, ['void', 'refunded'])) {
                throw new Exception("Order {$order->invoice_number} sudah dibatalkan sebelumnya.");
            }

            // Find supervisors for this outlet or global admin
            $supervisors = User::whereHas('roles', function ($q) {
                $q->whereIn('name', ['admin', 'supervisor']);
            })->where(function ($q) use ($order) {
                $q->where('outlet_id', $order->outlet_id)
                    ->orWhereHas('roles', fn ($r) => $r->where('name', 'admin'));
            })->get();

            $authorizedSupervisor = null;
            foreach ($supervisors as $supervisor) {
                if ($supervisor->pin_code && Hash::check($supervisorPin, $supervisor->pin_code)) {
                    $authorizedSupervisor = $supervisor;
                    break;
                }
            }

            if (! $authorizedSupervisor) {
                throw new Exception('PIN Supervisor salah atau tidak memiliki otorisasi.');
            }

            // Restore stocks & batches
            foreach ($order->items as $item) {
                $stockRow = ProductStock::where('product_id', $item->product_id)
                    ->where('variant_id', $item->variant_id)
                    ->where('outlet_id', $order->outlet_id)
                    ->lockForUpdate()
                    ->first();

                if ($stockRow) {
                    $stockBefore = $stockRow->stock;
                    $stockRow->increment('stock', $item->qty);
                    $stockAfter = $stockRow->fresh()->stock;

                    $latestBatch = ProductBatch::where('product_id', $item->product_id)
                        ->where('variant_id', $item->variant_id)
                        ->where('outlet_id', $order->outlet_id)
                        ->latest('id')
                        ->lockForUpdate()
                        ->first();
                    if ($latestBatch) {
                        $latestBatch->increment('qty_remaining', $item->qty);
                    }

                    InventoryMovement::create([
                        'product_id' => $item->product_id,
                        'variant_id' => $item->variant_id,
                        'outlet_id' => $order->outlet_id,
                        'type' => 'refund_in',
                        'reference_number' => 'VOID-'.$order->invoice_number,
                        'quantity' => $item->qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'user_id' => $currentUser->id,
                        'notes' => "Pembalikan stok void/refund: {$reason} (Disetujui: {$authorizedSupervisor->name})",
                    ]);
                }
            }

            // Revert Kasbon & Loyalty Points if applicable
            if ($order->customer) {
                if ($order->payment_method === 'kasbon') {
                    $order->customer->decrement('current_credit', min($order->customer->current_credit, $order->total));
                }
                if ($order->loyalty_points_redeemed > 0) {
                    $order->customer->increment('loyalty_points', $order->loyalty_points_redeemed);
                }
                if ($order->total >= 10000) {
                    $earnedPoints = intdiv((int) $order->total, 10000);
                    $order->customer->decrement('loyalty_points', min($order->customer->loyalty_points, $earnedPoints));
                }
            }

            $order->update([
                'payment_status' => 'void',
                'void_reason' => $reason,
                'void_by_user_id' => $authorizedSupervisor->id,
            ]);

            AuditLog::log('order.void', Order::class, $order->id, [
                'payment_status' => 'paid',
            ], [
                'payment_status' => 'void',
                'reason' => $reason,
            ], $authorizedSupervisor->id);

            return $order;
        });
    }
}
