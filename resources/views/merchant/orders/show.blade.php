@extends('layouts.app')
@section('title','Detail Order')

@section('content')
@php
  $inv = $order->invoice;

  $statusBadge = match ($order->status) {
    'pending' => 'bg-yellow-100 text-yellow-800',
    'confirmed' => 'bg-blue-100 text-blue-800',
    'processing' => 'bg-purple-100 text-purple-800',
    'delivered' => 'bg-green-100 text-green-800',
    'canceled' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-800',
  };

  $invBadge = $inv?->status === 'paid'
    ? 'bg-green-100 text-green-800'
    : 'bg-gray-100 text-gray-800';
@endphp

<div class="space-y-6">

  {{-- Header --}}
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Detail Order #{{ $order->id }}</h1>
      <p class="text-sm text-gray-500">Dibuat: {{ $order->created_at->format('Y-m-d H:i') }}</p>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('merchant.orders.index') }}"
         class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-100 transition">
        Kembali
      </a>

      <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $statusBadge }}">
        {{ ucfirst($order->status) }}
      </span>
    </div>
  </div>

  {{-- Info cards --}}
  <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    {{-- Customer --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5">
      <h2 class="text-sm font-semibold text-gray-900">Customer</h2>
      <div class="mt-3 space-y-1">
        <div class="font-medium text-gray-900">{{ $order->customer->name }}</div>
        <div class="text-sm text-gray-500">{{ $order->customer->email }}</div>
      </div>
    </div>

    {{-- Pengiriman --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5">
      <h2 class="text-sm font-semibold text-gray-900">Pengiriman</h2>
      <div class="mt-3 space-y-1">
        <div class="text-sm text-gray-500">Tanggal Kirim</div>
        <div class="font-medium text-gray-900">{{ $order->delivery_date->format('Y-m-d') }}</div>
      </div>
    </div>

    {{-- Invoice --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5">
      <h2 class="text-sm font-semibold text-gray-900">Invoice</h2>

      @if($inv)
        <div class="mt-3 space-y-2">
          <div class="font-medium text-gray-900">{{ $inv->invoice_no }}</div>
          <div class="text-sm text-gray-500">Terbit: {{ $inv->issued_at->format('Y-m-d H:i') }}</div>
          <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $invBadge }}">
            {{ ucfirst($inv->status) }}
          </span>
        </div>
      @else
        <div class="mt-3 text-sm text-gray-500">Belum ada invoice.</div>
      @endif
    </div>
  </div>

  {{-- Items --}}
  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
    <div class="border-b border-gray-200 p-5 flex items-center justify-between">
      <div>
        <h2 class="text-lg font-semibold text-gray-900">Item Pesanan</h2>
        <p class="text-sm text-gray-500">Rincian menu yang dipesan.</p>
      </div>
      <div class="text-right">
        <div class="text-xs text-gray-500">Total</div>
        <div class="text-lg font-bold text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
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

          <tr class="bg-gray-50">
            <td class="px-6 py-4" colspan="3">
              <span class="font-semibold text-gray-900">Total</span>
            </td>
            <td class="px-6 py-4 text-right font-bold text-gray-900">
              Rp {{ number_format($order->total, 0, ',', '.') }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection