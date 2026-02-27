<?php

namespace App\Menu\Repositories;

use App\Menu\Contracts\MenuRepositoryInterface;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentMenuRepository implements MenuRepositoryInterface
{
    public function paginateByMerchant(int $merchantId, int $perPage = 10): LengthAwarePaginator
    {
        return Menu::where('merchant_id', $merchantId)
            ->latest()
            ->paginate($perPage);
    }

    public function findOwnedByMerchantOrFail(int $menuId, int $merchantId): Menu
    {
        return Menu::where('id', $menuId)
            ->where('merchant_id', $merchantId)
            ->firstOrFail();
    }

    public function create(array $data): Menu
    {
        return Menu::create($data);
    }

    public function update(Menu $menu, array $data): Menu
    {
        $menu->update($data);
        return $menu;
    }

    public function delete(Menu $menu): void
    {
        $menu->delete();
    }

    public function searchMerchants(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $keyword = trim($filters['keyword'] ?? '');
        $location = trim($filters['location'] ?? '');

        return User::query()
            ->where('role', 'merchant')
            ->with('merchantProfile')
            ->whereHas('menus', function ($mq) {
                $mq->where('is_active', true);
            })
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($qq) use ($keyword) {
                    $qq->where('name', 'like', "%{$keyword}%")
                    ->orWhereHas('merchantProfile', function ($pq) use ($keyword) {
                        $pq->where('company_name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('menus', function ($mq) use ($keyword) {
                        $mq->where('is_active', true)
                            ->where(function ($mm) use ($keyword) {
                                $mm->where('name', 'like', "%{$keyword}%")
                                    ->orWhere('description', 'like', "%{$keyword}%");
                            });
                    });
                });
            })
            ->when($location !== '', function ($q) use ($location) {
                $q->whereHas('merchantProfile', function ($pq) use ($location) {
                    $pq->where('address', 'like', "%{$location}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}