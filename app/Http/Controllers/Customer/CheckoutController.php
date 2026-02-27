<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\Menu;
use App\Models\User;
use App\Order\Contracts\OrderRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly OrderRepositoryInterface $orders) {}

    public function form(User $merchant): View
    {
        abort_unless($merchant->role === 'merchant', 404);

        $merchantUser = $merchant->load('merchantProfile');

        $menus = Menu::query()
            ->where('merchant_id', $merchantUser->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'merchant_id', 'name', 'description', 'price', 'photo_path']);

        return view('customer.checkout.form', compact('merchantUser', 'menus'));
    }

    public function submit(CheckoutRequest $request): RedirectResponse
    {
        $customerId = $request->user()->id;

        [$order, $invoice] = $this->orders->checkout($customerId, $request->validated());

        return redirect()
            ->route('customer.invoices.show', $order->id)
            ->with('success', 'Order berhasil dibuat. Invoice telah diterbitkan.');
    }
}
