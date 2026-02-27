@extends('layouts.app')
@section('title','Dashboard Merchant')

@section('content')
<div class="space-y-6">

  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Dashboard Merchant</h1>
    </div>
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <p class="text-sm text-gray-500">Total Menu</p>
      <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalMenus }}</p>
      <p class="mt-1 text-xs text-gray-400">Menu aktif & non-aktif</p>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <p class="text-sm text-gray-500">Total Order</p>
      <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalOrders }}</p>
      <p class="mt-1 text-xs text-gray-400">Semua status</p>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <p class="text-sm text-gray-500">Order Pending</p>
      <p class="mt-2 text-3xl font-bold text-gray-900">{{ $pendingOrders }}</p>
      <p class="mt-1 text-xs text-gray-400">Perlu diproses</p>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <p class="text-sm text-gray-500">Total Pendapatan</p>
      <p class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
      <p class="mt-1 text-xs text-gray-400">Confirmed / Processing / Delivered</p>
    </div>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">
    <div class="border-b border-gray-200 p-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-lg font-semibold text-gray-900">5 Order Terbaru</h2>
        <p class="text-sm text-gray-500">Pantau order yang baru masuk</p>
      </div>

      <a href="{{ route('merchant.orders.index') }}"
         class="text-sm font-medium text-blue-600 hover:underline">
        Lihat semua 
      </a>
    </div>

    @if($latestOrders->count() === 0)
      <div class="p-6">
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-gray-700">
          Belum ada order masuk.
        </div>
      </div>
    @else
      <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
              <th class="px-6 py-3">ID</th>
              <th class="px-6 py-3">Customer</th>
              <th class="px-6 py-3">Tanggal Kirim</th>
              <th class="px-6 py-3">Status</th>
              <th class="px-6 py-3">Total</th>
              <th class="px-6 py-3">Invoice</th>
              {{-- <th class="px-6 py-3 text-right">Aksi</th> --}}
            </tr>
          </thead>

          <tbody>
            @foreach($latestOrders as $o)
              <tr class="bg-white border-b hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                  #{{ $o->id }}
                </td>
                <td class="px-6 py-4 text-gray-900">
                  <div class="font-medium text-gray-900">{{ $o->customer->name }}</div>
                  <div class="text-xs text-gray-500">{{ $o->customer->email }}</div>
                </td>
                <td class="px-6 py-4 text-gray-900">
                  {{ $o->delivery_date->format('Y-m-d') }}
                </td>
                <td class="px-6 py-4">
                  @php
                    $badge = match ($o->status) {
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
                  @endphp
                  <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $badge }}">
                    {{ ucfirst($o->status) }}
                  </span>
                </td>
                <td class="px-6 py-4 font-semibold text-gray-900">
                  Rp {{ number_format($o->total, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4">
                  @if($o->invoice)
                    <div class="font-medium text-gray-900">{{ $o->invoice->invoice_no }}</div>
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $invBadge }}">
                      {{ ucfirst($o->invoice->status) }}
                    </span>
                  @else
                    <span class="text-gray-400">-</span>
                  @endif
                </td>
                {{-- <td class="px-6 py-4 text-right">
                  <a href="{{ route('merchant.orders.show', $o->id) }}"
                     class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-sm font-medium text-blue-600 ring-1 ring-gray-200 hover:bg-gray-50">
                    Detail
                  </a>
                </td> --}}
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

</div>
@endsection