<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerDashboard extends Controller
{
    public function index(Request $request): View
    {
        $customerId = $request->user()->id;

        $orders = Order::with(['invoice', 'merchant.merchantProfile'])
            ->where('customer_id', $customerId)
            ->latest()
            ->paginate(10);

        return view('customer.dashboard.index', compact('orders'));
    }
}
