<?php

namespace App\Order\Repositories;

use App\Models\Invoice;
use App\Models\Menu;
use App\Models\Order;
use App\Order\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function addItem(Order $order, array $itemData): void
    {
        $order->items()->create($itemData);
    }

    public function paginateForMerchant(int $merchantId, int $perPage = 10): LengthAwarePaginator
    {
        return Order::with(['invoice','customer'])
            ->where('merchant_id', $merchantId)
            ->latest()
            ->paginate($perPage);
    }

    public function findForCustomerOrFail(int $orderId, int $customerId): Order
    {
        return Order::with(['items.menu','invoice','merchant.merchantProfile'])
            ->where('id', $orderId)
            ->where('customer_id', $customerId)
            ->firstOrFail();
    }

    public function findForMerchantOrFail(int $orderId, int $merchantId): Order
    {
        return Order::with(['items.menu','invoice','customer'])
            ->where('id', $orderId)
            ->where('merchant_id', $merchantId)
            ->firstOrFail();
    }

    public function updateForMerchant(Order $order, array $data): Order
    {
        $order->update([
            'status' => $data['status'],
        ]);

        if ($order->relationLoaded('invoice') === false) {
            $order->load('invoice');
        }

        if ($order->invoice && array_key_exists('invoice_status', $data) && $data['invoice_status'] !== null) {
            $order->invoice->update([
                'status' => $data['invoice_status'],
            ]);
        }

        return $order->fresh(['invoice','customer']);
    }

    public function checkout(int $customerId, array $payload): array
    {
        return DB::transaction(function () use ($customerId, $payload) {
            $items = $payload['items'] ?? [];

            $items = array_values(array_filter($items, function ($it) {
                return (int)($it['qty'] ?? 0) > 0;
            }));

            if (empty($items)) {
                throw ValidationException::withMessages([
                    'items' => 'Item order tidak boleh kosong. Silakan tambahkan minimal 1 menu.',
                ]);
            }

            $merchantId = (int) ($payload['merchant_id'] ?? 0);
            if ($merchantId < 1) {
                throw ValidationException::withMessages([
                    'merchant_id' => 'Merchant tidak valid.',
                ]);
            }

            $subtotal = 0.0;
            $itemsSnapshot = [];

            foreach ($items as $i => $it) {
                $menuId = (int) ($it['menu_id'] ?? 0);
                $qty = (int) ($it['qty'] ?? 0);

                if ($qty < 1) {
                    throw ValidationException::withMessages([
                        "items.$i.qty" => 'Qty minimal 1.',
                    ]);
                }

                $menu = Menu::query()
                    ->where('id', $menuId)
                    ->where('merchant_id', $merchantId)
                    ->where('is_active', true)
                    ->first();

                if (!$menu) {
                    throw ValidationException::withMessages([
                        "items.$i.menu_id" => 'Menu tidak valid.',
                    ]);
                }

                $line = $qty * (float) $menu->price;
                $subtotal += $line;

                $itemsSnapshot[] = [
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'price' => $menu->price,
                    'line_total' => $line,
                ];
            }

            $order = $this->create([
                'customer_id'   => $customerId,
                'merchant_id'   => $merchantId,
                'delivery_date' => $payload['delivery_date'],
                'status'        => 'pending',
                'subtotal'      => $subtotal,
                'total'         => $subtotal,
            ]);

            foreach ($itemsSnapshot as $row) {
                $this->addItem($order, $row);
            }

            $invoice = Invoice::create([
                'order_id'   => $order->id,
                'invoice_no' => $this->generateInvoiceNo($order->id),
                'issued_at'  => now(),
                'status'     => 'unpaid',
                'total'      => $order->total,
            ]);

            return [
                $order->fresh(['items.menu','invoice']),
                $invoice,
            ];
        });
    }

    private function generateInvoiceNo(int $orderId): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . str_pad((string)$orderId, 6, '0', STR_PAD_LEFT);
    }
}