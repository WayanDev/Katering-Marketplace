<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantDashboard extends Controller
{
    public function index(Request $request): View
    {
        $merchant = $request->user();

        $totalMenus = $merchant->menus()->count();

        $totalOrders = $merchant->merchantOrders()->count();

        $pendingOrders = $merchant->merchantOrders()
            ->where('status', 'pending')
            ->count();

        $totalRevenue = $merchant->merchantOrders()
            ->whereIn('status', ['confirmed','processing','delivered'])
            ->sum('total');

        $latestOrders = $merchant->merchantOrders()
            ->with(['customer','invoice'])
            ->latest()
            ->limit(5)
            ->get();

        return view('merchant.dashboard.index', compact(
            'totalMenus',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'latestOrders'
        ));
    }
}
