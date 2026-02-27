@extends('layouts.app')
@section('title','Dashboard Customer')

@section('content')
<div class="space-y-6">

  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Dashboard Kantor</h1>
      <p class="text-sm text-gray-500">Ringkasan order dan invoice kantor Anda.</p>
    </div>

    <a href="{{ route('customer.search') }}"
       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition">
      Cari Katering / Menu
    </a>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
    <div class="border-b border-gray-200 p-5">
      <h2 class="text-lg font-semibold text-gray-900">Order Saya</h2>
      <p class="text-sm text-gray-500">Daftar pesanan yang pernah dibuat.</p>
    </div>

    @if($orders->count() === 0)
      <div class="p-10 text-center text-gray-500">
        Belum ada order.
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-gray-50 text-xs uppercase text-gray-600 tracking-wider">
            <tr>
              <th class="px-6 py-4">Order</th>
              <th class="px-6 py-4">Merchant</th>
              <th class="px-6 py-4">Tanggal Kirim</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Total</th>
              <th class="px-6 py-4">Invoice</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @foreach($orders as $o)
              @php
                $orderBadge = match ($o->status) {
                  'pending' => 'bg-yellow-100 text-yellow-800',
                  'confirmed' => 'bg-blue-100 text-blue-800',
                  'processing' => 'bg-purple-100 text-purple-800',
                  'delivered' => 'bg-green-100 text-green-800',
                  'canceled' => 'bg-red-100 text-red-800',
                  default => 'bg-gray-100 text-gray-800',
                };

                $invBadge = $o->invoice?->status === 'paid'
                  ? 'bg-green-100 text-green-800'
                  : 'bg-gray-100 text-gray-800';

                $merchantName = $o->merchant->merchantProfile->company_name ?? $o->merchant->name;
                $merchantAddr = $o->merchant->merchantProfile->address ?? null;
              @endphp

              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  <div class="font-semibold text-gray-900">#{{ $o->id }}</div>
                  <div class="text-xs text-gray-500">{{ $o->created_at->format('Y-m-d H:i') }}</div>
                </td>

                <td class="px-6 py-4">
                  <div class="font-medium text-gray-900">{{ $merchantName }}</div>
                  @if($merchantAddr)
                    <div class="text-xs text-gray-500">{{ $merchantAddr }}</div>
                  @endif
                </td>

                <td class="px-6 py-4 font-medium text-gray-900">
                  {{ $o->delivery_date->format('Y-m-d') }}
                </td>

                <td class="px-6 py-4">
                  <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $orderBadge }}">
                    {{ ucfirst($o->status) }}
                  </span>
                </td>

                <td class="px-6 py-4 font-semibold text-gray-900">
                  Rp {{ number_format($o->total, 0, ',', '.') }}
                </td>

                <td class="px-6 py-4">
                  @if($o->invoice)
                    <a href="{{ route('customer.invoices.show', $o->id) }}"
                       class="font-medium text-blue-600 hover:underline">
                      {{ $o->invoice->invoice_no }}
                    </a>
                    <div class="mt-1">
                      <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $invBadge }}">
                        {{ ucfirst($o->invoice->status) }}
                      </span>
                    </div>
                  @else
                    <span class="text-gray-400">Belum ada</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-gray-200">
        {{ $orders->links() }}
      </div>
    @endif
  </div>

</div>
@endsection