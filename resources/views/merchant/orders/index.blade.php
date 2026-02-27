@extends('layouts.app')
@section('title','Orders Merchant')

@section('content')
<div class="space-y-6">

  <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
      <p class="text-sm text-gray-500">Daftar pesanan yang masuk dari customer.</p>
    </div>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
    @if($list->count() === 0)
      <div class="p-10 text-center text-gray-500">
        Belum ada order masuk.
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-gray-50 text-xs uppercase text-gray-600 tracking-wider">
            <tr>
              <th class="px-6 py-4">Order</th>
              <th class="px-6 py-4">Customer</th>
              <th class="px-6 py-4">Tanggal Kirim</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Total</th>
              <th class="px-6 py-4">Invoice</th>
              <th class="px-6 py-4 text-right">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @foreach($list as $o)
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

              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  <div class="font-semibold text-gray-900">#{{ $o->id }}</div>
                </td>

                <td class="px-6 py-4">
                  <div class="font-medium text-gray-900">{{ $o->customer->name }}</div>
                  <div class="text-xs text-gray-500">{{ $o->customer->email }}</div>
                </td>

                <td class="px-6 py-4 text-gray-900">
                  {{ $o->delivery_date->format('Y-m-d') }}
                </td>

                <td class="px-6 py-4">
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

                <td class="px-6 py-4 text-right">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('merchant.orders.show', $o->id) }}"
                      class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-gray-100 transition">
                      Detail
                    </a>

                    <button type="button"
                      data-modal-target="update-modal-{{ $o->id }}"
                      data-modal-toggle="update-modal-{{ $o->id }}"
                      class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition">
                      Update
                    </button>
                  </div>
                </td>

                {{-- Modal Update --}}
                <div id="update-modal-{{ $o->id }}" tabindex="-1"
                  class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40 p-4">
                  <div class="relative w-full max-w-md rounded-2xl bg-white shadow-lg">
                    <div class="p-6">

                      <div class="flex items-start justify-between gap-3">
                        <div>
                          <h3 class="text-lg font-semibold text-gray-900">Update Order #{{ $o->id }}</h3>
                          <p class="text-sm text-gray-500">Ubah status order dan invoice.</p>
                        </div>
                        <button type="button" data-modal-hide="update-modal-{{ $o->id }}"
                          class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                          </svg>
                        </button>
                      </div>

                      <div class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                          <span class="text-gray-500">Customer</span>
                          <span class="font-medium text-gray-900">{{ $o->customer->name }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                          <span class="text-gray-500">Tanggal Kirim</span>
                          <span class="font-medium text-gray-900">{{ $o->delivery_date->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                          <span class="text-gray-500">Total</span>
                          <span class="font-semibold text-gray-900">Rp {{ number_format($o->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                          <span class="text-gray-500">Invoice</span>
                          <span class="font-medium text-gray-900">
                            {{ $o->invoice?->invoice_no ?? '-' }}
                          </span>
                        </div>
                      </div>

                      <form method="POST" action="{{ route('merchant.orders.update', $o->id) }}" class="mt-6 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                          <label class="block mb-2 text-sm font-medium text-gray-700">Status Order</label>
                          <select name="status"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                  focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            @foreach(['pending','confirmed','processing','delivered','canceled'] as $st)
                              <option value="{{ $st }}" @selected($o->status === $st)>
                                {{ ucfirst($st) }}
                              </option>
                            @endforeach
                          </select>
                        </div>

                        <div>
                          <label class="block mb-2 text-sm font-medium text-gray-700">Status Invoice</label>

                          @if($o->invoice)
                            <select name="invoice_status"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                    focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                              @foreach(['unpaid','paid','canceled'] as $ist)
                                <option value="{{ $ist }}" @selected($o->invoice->status === $ist)>
                                  {{ ucfirst($ist) }}
                                </option>
                              @endforeach
                            </select>
                          @else
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm text-gray-600">
                              Invoice belum tersedia.
                            </div>
                          @endif
                        </div>

                        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                          <button type="button" data-modal-hide="update-modal-{{ $o->id }}"
                            class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200">
                            Batal
                          </button>

                          <button type="submit"
                            class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
                            Simpan Perubahan
                          </button>
                        </div>
                      </form>

                    </div>
                  </div>
                </div>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-gray-200">
        {{ $list->links() }}
      </div>
    @endif
  </div>
</div>
@endsection