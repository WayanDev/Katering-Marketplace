<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Order\Contracts\OrderRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantOrderController extends Controller
{
    public function __construct(private readonly OrderRepositoryInterface $orders) {}

    public function index(Request $request): View
    {
        $merchantId = $request->user()->id;

        $list = $this->orders->paginateForMerchant($merchantId, 10);

        return view('merchant.orders.index', compact('list'));
    }

    public function show(Request $request, Order $order): View
    {
        $merchantId = $request->user()->id;

        $model = $this->orders->findForMerchantOrFail($order->id, $merchantId);

        return view('merchant.orders.show', ['order' => $model]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $merchantId = $request->user()->id;

        $data = $request->validate([
            'status' => ['required','string','in:pending,confirmed,processing,delivered,canceled'],
            'invoice_status' => ['nullable','string','in:unpaid,paid,canceled'],
        ]);

        $model = $this->orders->findForMerchantOrFail($order->id, $merchantId);

        $this->orders->updateForMerchant($model, $data);

        return back()->with('success', 'Order & invoice berhasil diupdate.');
    }
}
