<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PublicInvoiceController extends Controller
{
    /**
     * Public Online Digital Receipt
     */
    public function show(string $uuid): View
    {
        $order = Order::where('uuid', $uuid)
            ->with(['outlet', 'customer', 'user', 'items.product', 'items.variant', 'payments'])
            ->firstOrFail();

        return view('invoices.public_receipt', compact('order'));
    }

    /**
     * Thermal Print Receipt View (58mm / 80mm formatted for browser print)
     */
    public function printThermal(string $uuid): View
    {
        $order = Order::where('uuid', $uuid)
            ->with(['outlet', 'customer', 'user', 'items.product', 'items.variant', 'payments'])
            ->firstOrFail();

        return view('invoices.thermal_print', compact('order'));
    }

    /**
     * Return ESC/POS Payload for QZ Tray / RawBT Hardware Printers
     */
    public function escposPayload(string $uuid): JsonResponse
    {
        $order = Order::where('uuid', $uuid)
            ->with(['outlet', 'customer', 'user', 'items.product', 'items.variant'])
            ->firstOrFail();

        $outlet = $order->outlet;
        $width = $outlet->printer_type === 'thermal_58mm' ? 32 : 42;

        $lines = [];
        $lines[] = ['align' => 'center', 'text' => strtoupper($outlet->name), 'bold' => true];
        if ($outlet->address) {
            $lines[] = ['align' => 'center', 'text' => $outlet->address];
        }
        if ($outlet->phone) {
            $lines[] = ['align' => 'center', 'text' => 'Telp: ' . $outlet->phone];
        }
        $lines[] = ['align' => 'center', 'text' => str_repeat('-', $width)];

        $lines[] = ['align' => 'left', 'text' => 'No: ' . $order->invoice_number];
        $lines[] = ['align' => 'left', 'text' => 'Tgl: ' . $order->created_at->format('d/m/Y H:i')];
        $lines[] = ['align' => 'left', 'text' => 'Kasir: ' . $order->user->name];
        if ($order->customer) {
            $lines[] = ['align' => 'left', 'text' => 'Pelanggan: ' . $order->customer->name];
        }
        $lines[] = ['align' => 'center', 'text' => str_repeat('-', $width)];

        foreach ($order->items as $item) {
            $name = $item->product->name . ($item->variant ? ' (' . $item->variant->name . ')' : '');
            $lines[] = ['align' => 'left', 'text' => $name];
            $detail = sprintf('%d x %s', $item->qty, number_format($item->unit_price, 0, ',', '.'));
            $sub = number_format($item->total_price, 0, ',', '.');
            $lines[] = ['align' => 'right', 'text' => sprintf('%-20s %10s', $detail, $sub)];
        }

        $lines[] = ['align' => 'center', 'text' => str_repeat('-', $width)];
        $lines[] = ['align' => 'right', 'text' => 'Subtotal: Rp ' . number_format($order->subtotal, 0, ',', '.')];
        if ($order->discount_amount > 0) {
            $lines[] = ['align' => 'right', 'text' => 'Diskon: -Rp ' . number_format($order->discount_amount, 0, ',', '.')];
        }
        if ($order->tax_amount > 0) {
            $lines[] = ['align' => 'right', 'text' => 'PPN: Rp ' . number_format($order->tax_amount, 0, ',', '.')];
        }
        if ($order->service_charge_amount > 0) {
            $lines[] = ['align' => 'right', 'text' => 'Layanan: Rp ' . number_format($order->service_charge_amount, 0, ',', '.')];
        }
        $lines[] = ['align' => 'right', 'text' => 'TOTAL: Rp ' . number_format($order->total, 0, ',', '.'), 'bold' => true];
        $lines[] = ['align' => 'right', 'text' => 'Bayar (' . strtoupper($order->payment_method) . '): Rp ' . number_format($order->paid_amount, 0, ',', '.')];
        if ($order->change_amount > 0) {
            $lines[] = ['align' => 'right', 'text' => 'Kembali: Rp ' . number_format($order->change_amount, 0, ',', '.')];
        }

        $lines[] = ['align' => 'center', 'text' => str_repeat('=', $width)];
        if ($outlet->receipt_footer) {
            foreach (explode("\n", $outlet->receipt_footer) as $fLine) {
                $lines[] = ['align' => 'center', 'text' => trim($fLine)];
            }
        }

        return response()->json([
            'success' => true,
            'printer_type' => $outlet->printer_type,
            'invoice_number' => $order->invoice_number,
            'lines' => $lines,
        ]);
    }
}
