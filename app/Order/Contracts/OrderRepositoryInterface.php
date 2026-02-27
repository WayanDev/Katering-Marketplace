<?php

namespace App\Order\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;
    public function addItem(Order $order, array $itemData): void;
    public function findForCustomerOrFail(int $orderId, int $customerId): Order;
    public function findForMerchantOrFail(int $orderId, int $merchantId): Order;
    public function paginateForMerchant(int $merchantId, int $perPage = 10): LengthAwarePaginator;
    public function updateForMerchant(Order $order, array $data): Order;
    public function checkout(int $customerId, array $payload): array;
}