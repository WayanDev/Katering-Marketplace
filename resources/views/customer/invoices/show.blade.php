@extends('layouts.app')
@section('title','Invoice')

@section('content')
@php
  $mp = $order->merchant->merchantProfile;

  $merchantName = $mp->company_name ?? $order->merchant->name;
  $merchantAddr = $mp->address ?? '-';
  $merchantPhone = $mp->phone ?? '-';

  $invBadge = match ($invoice->status) {
    'paid' => 'bg-green-100 text-green-800',
    'unpaid' => 'bg-yellow-100 text-yellow-800',
    'canceled' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-800',
  };

  $orderBadge = match ($order->status) {
    'pending' => 'bg-yellow-100 text-yellow-800',
    'confirmed' => 'bg-blue-100 text-blue-800',
    'processing' => 'bg-purple-100 text-purple-800',
    'delivered' => 'bg-green-100 text-green-800',
    'canceled' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-800',
  };
@endphp

<div class="max-w-5xl mx-auto space-y-6">

  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Invoice</h1>
      <p class="text-sm text-gray-500">Detail invoice dan pesanan Anda.</p>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('customer.dashboard') }}"
         class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition">
         Dashboard
      </a>

      <button type="button" onclick="window.print()"
        class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-black focus:ring-4 focus:ring-gray-300 transition">
        Print
      </button>
    </div>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <div class="text-sm text-gray-500">Invoice No</div>
        <div class="text-xl font-bold text-gray-900">{{ $invoice->invoice_no }}</div>
        <div class="text-sm text-gray-500 mt-1">
          Terbit: {{ $invoice->issued_at->format('Y-m-d H:i') }}
        </div>
      </div>

      <div class="flex flex-col items-start sm:items-end gap-2">
        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $invBadge }}">
          Invoice: {{ ucfirst($invoice->status) }}
        </span>
        <div class="text-sm text-gray-500">Total</div>
        <div class="text-2xl font-extrabold text-gray-900">
          Rp {{ number_format($invoice->total, 0, ',', '.') }}
        </div>
      </div>
    </div>

    <div class="p-6 grid grid-cols-1 gap-4 lg:grid-cols-2">

      <div class="rounded-xl border border-gray-200 p-4">
        <div class="text-sm font-semibold text-gray-900">Info Order</div>
        <div class="mt-3 space-y-1 text-sm text-gray-700">
          <div class="flex items-center justify-between">
            <span class="text-gray-500">Order ID</span>
            <span class="font-medium text-gray-900">#{{ $order->id }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-gray-500">Tanggal Kirim</span>
            <span class="font-medium text-gray-900">{{ $order->delivery_date->format('Y-m-d') }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-gray-500">Status</span>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $orderBadge }}">
              {{ ucfirst($order->status) }}
            </span>
          </div>
        </div>
      </div>

      <div class="rounded-xl border border-gray-200 p-4">
        <div class="text-sm font-semibold text-gray-900">Merchant</div>
        <div class="mt-3 space-y-1 text-sm text-gray-700">
          <div class="font-semibold text-gray-900">{{ $merchantName }}</div>
          <div class="text-gray-500">{{ $merchantAddr }}</div>
          <div class="text-gray-500">Kontak: {{ $merchantPhone }}</div>
        </div>
      </div>

    </div>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
    <div class="border-b border-gray-200 p-6 flex items-center justify-between">
      <div>
        <h2 class="text-lg font-semibold text-gray-900">Detail Item</h2>
        <p class="text-sm text-gray-500">Rincian menu yang dipesan.</p>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-600 tracking-wider">
          <tr>
            <th class="px-6 py-4">Menu</th>
            <th class="px-6 py-4">Harga</th>
            <th class="px-6 py-4">Qty</th>
            <th class="px-6 py-4 text-right">Subtotal</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          @foreach($order->items as $it)
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4">
                <div class="font-medium text-gray-900">
                  {{ $it->menu->name ?? ('Menu ID '.$it->menu_id) }}
                </div>
              </td>
              <td class="px-6 py-4 font-medium text-gray-900">
                Rp {{ number_format($it->price, 0, ',', '.') }}
              </td>
              <td class="px-6 py-4 text-gray-900">
                {{ $it->qty }}
              </td>
              <td class="px-6 py-4 text-right font-semibold text-gray-900">
                Rp {{ number_format($it->line_total, 0, ',', '.') }}
              </td>
            </tr>
          @endforeach
        </tbody>

        <tfoot class="bg-gray-50">
          <tr>
            <td class="px-6 py-4 font-semibold text-gray-900" colspan="3">Total</td>
            <td class="px-6 py-4 text-right font-extrabold text-gray-900">
              Rp {{ number_format($order->total, 0, ',', '.') }}
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

</div>

<style>
@media print {
  nav, footer, button { display: none !important; }
  body { background: #fff !important; }
}
</style>
@endsection