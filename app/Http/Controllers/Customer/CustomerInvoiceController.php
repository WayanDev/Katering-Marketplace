<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Order\Contracts\OrderRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerInvoiceController extends Controller
{
    public function __construct(private OrderRepositoryInterface $orders) {}


    public function show(Request $request, Order $order): View
    {
        $customerId = $request->user()->id;

        $model = $this->orders->findForCustomerOrFail($order->id, $customerId);

        return view('customer.invoices.show', [
            'order'   => $model,
            'invoice' => $model->invoice,
        ]);
    }
}
