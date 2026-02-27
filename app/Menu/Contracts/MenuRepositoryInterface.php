<?php

namespace App\Menu\Contracts;

use App\Models\Menu;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MenuRepositoryInterface
{
    public function paginateByMerchant(int $merchantId, int $perPage = 10): LengthAwarePaginator;

    public function findOwnedByMerchantOrFail(int $menuId, int $merchantId): Menu;

    public function create(array $data): Menu;

    public function update(Menu $menu, array $data): Menu;

    public function delete(Menu $menu): void;

    public function searchMerchants(array $filters, int $perPage = 12): LengthAwarePaginator;
}