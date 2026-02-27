@extends('layouts.app')
@section('title','Checkout')

@section('content')
@php
  $mp = $merchantUser->merchantProfile;
  $merchantName = $mp->company_name ?? $merchantUser->name;
  $merchantAddr = $mp->address ?? null;
@endphp

<div class="max-w-6xl mx-auto space-y-6">

  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Menu {{ $merchantName }}</h1>
      <p class="text-sm text-gray-500">Tambah menu ke pesanan, atur qty, lalu buat invoice.</p>
    </div>
    <a href="{{ route('customer.search') }}"
       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition">
       Kembali
    </a>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5">
    <div class="text-sm text-gray-500">Alamat</div>
    <div class="font-semibold text-gray-900">{{ $merchantAddr ?? '-' }}</div>
  </div>

  <form method="POST" action="{{ route('customer.checkout.submit') }}" id="checkoutForm">
    @csrf
    <input type="hidden" name="merchant_id" value="{{ $merchantUser->id }}">

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

      <div class="lg:col-span-2 space-y-4">
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5">
          <h2 class="text-lg font-semibold text-gray-900">Tanggal Pengiriman</h2>
          <p class="text-sm text-gray-500 mb-4">Pilih tanggal pengiriman makanan.</p>

          <label for="delivery_date" class="block mb-2 text-sm font-medium text-gray-700">
            Tanggal Kirim <span class="text-red-500">*</span>
          </label>
          <input type="date" id="delivery_date" name="delivery_date" value="{{ old('delivery_date') }}"
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                   focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
          @error('delivery_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
          <div class="border-b border-gray-200 p-5">
            <h2 class="text-lg font-semibold text-gray-900">Daftar Menu</h2>
          </div>

          @if($menus->count() === 0)
            <div class="p-10 text-center text-gray-500">Menu belum tersedia.</div>
          @else
            <div class="divide-y divide-gray-100">
              @foreach($menus as $m)
                <div class="p-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                  <div class="flex items-center gap-4">
                    @if($m->photo_path)
                      <img src="{{ asset('storage/'.$m->photo_path) }}"
                           class="w-16 h-16 rounded-xl object-cover ring-1 ring-gray-200" alt="">
                    @else
                      <div class="w-16 h-16 rounded-xl bg-gray-200 flex items-center justify-center text-gray-500 text-xs">
                        No Image
                      </div>
                    @endif

                    <div class="min-w-0">
                      <div class="font-semibold text-gray-900">{{ $m->name }}</div>
                      @if($m->description)
                        <div class="text-sm text-gray-600 line-clamp-2">{{ $m->description }}</div>
                      @endif
                      <div class="mt-1 text-sm font-semibold text-gray-900">
                        Rp {{ number_format($m->price, 0, ',', '.') }}
                      </div>
                    </div>
                  </div>

                  <button type="button"
                    class="add-btn inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition"
                    data-id="{{ $m->id }}"
                    data-name="{{ e($m->name) }}"
                    data-price="{{ (float)$m->price }}">
                    Tambah
                  </button>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>

      <div class="lg:col-span-1">
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5 sticky top-6">
          <h2 class="text-lg font-semibold text-gray-900">Pesanan</h2>
          <p class="text-sm text-gray-500 mb-4">Menu yang kamu pilih akan muncul di sini.</p>

          <div id="cartEmpty" class="text-sm text-gray-500">
            Belum ada menu dipilih.
          </div>

          <div id="cartList" class="space-y-3 hidden"></div>

          <div id="cartInputs"></div>

          <div class="mt-4 border-t border-gray-200 pt-4">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">Total</span>
              <span class="text-lg font-bold text-gray-900">Rp <span id="cartTotal">0</span></span>
            </div>

            <button type="button" id="btnSubmitCheckout"
                class="mt-4 w-full inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition">
                Buat Order & Invoice
            </button>

            @error('items')
              <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

    </div>

    {{-- Modal: Cart Empty Warning --}}
    <div id="modal-cart-empty" tabindex="-1"
    class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40 p-4">
        <div class="relative w-full max-w-md rounded-2xl bg-white shadow-lg">
            <div class="p-6 text-center">
            <svg class="mx-auto mb-4 h-12 w-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>

            <h3 class="mb-2 text-lg font-semibold text-gray-900">Pesanan masih kosong</h3>
            <p class="mb-6 text-sm text-gray-600">
                Silakan tambahkan minimal 1 menu sebelum membuat order.
            </p>

            <button type="button" data-modal-hide="modal-cart-empty"
                class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
                Oke, Tambah Menu
            </button>
            </div>
        </div>
    </div>

    {{-- Modal: Submit Confirmation --}}
    <div id="modal-checkout-confirm" tabindex="-1"
    class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40 p-4">
        <div class="relative w-full max-w-md rounded-2xl bg-white shadow-lg">
            <div class="p-6">
            <div class="flex items-start gap-3">
                <div class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                </div>
                <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Checkout</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Anda yakin ingin membuat order dan menerbitkan invoice?
                </p>
                <div class="mt-3 text-sm text-gray-700">
                    Total: <span class="font-bold text-gray-900">Rp <span id="confirmTotal">0</span></span>
                </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" data-modal-hide="modal-checkout-confirm"
                class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200">
                Batal
                </button>

                <button type="button" id="btnConfirmSubmit"
                class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
                Ya, Buat Order
                </button>
            </div>
            </div>
        </div>
    </div>
  </form>
</div>

<script>
    (function () {
    const addButtons = document.querySelectorAll('.add-btn');

    const cartEmpty = document.getElementById('cartEmpty');
    const cartList = document.getElementById('cartList');
    const cartInputs = document.getElementById('cartInputs');
    const cartTotalEl = document.getElementById('cartTotal');

    const btnSubmitCheckout = document.getElementById('btnSubmitCheckout');
    const btnConfirmSubmit = document.getElementById('btnConfirmSubmit');
    const confirmTotalEl = document.getElementById('confirmTotal');
    const form = document.getElementById('checkoutForm');

    const cart = {};

    const formatIDR = (n) => {
        const v = Math.round(Number(n) || 0);
        return v.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    };

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    document.querySelectorAll('[data-modal-hide]').forEach((btn) => {
        btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-modal-hide');
        closeModal(target);
        });
    });

    function cartCount() {
        return Object.keys(cart).length;
    }

    function cartTotal() {
        let total = 0;
        Object.keys(cart).forEach((id) => {
        const it = cart[id];
        total += (it.qty * it.price);
        });
        return total;
    }

    function recalc() {
        const ids = Object.keys(cart);

        if (ids.length === 0) {
        cartEmpty.classList.remove('hidden');
        cartList.classList.add('hidden');
        cartList.innerHTML = '';
        cartInputs.innerHTML = '';
        cartTotalEl.textContent = '0';
        return;
        }

        cartEmpty.classList.add('hidden');
        cartList.classList.remove('hidden');

        cartList.innerHTML = '';
        cartInputs.innerHTML = '';

        let total = 0;
        let index = 0;

        ids.forEach((id) => {
        const item = cart[id];
        const line = item.qty * item.price;
        total += line;

        const row = document.createElement('div');
        row.className = 'rounded-xl border border-gray-200 bg-gray-50 p-3';

        row.innerHTML = `
            <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="text-sm font-semibold text-gray-900 truncate">${item.name}</div>
                <div class="text-xs text-gray-500 mt-1">Rp ${formatIDR(item.price)} / porsi</div>
            </div>
            <button type="button"
                class="remove-btn text-red-600 text-sm font-medium hover:underline"
                data-id="${item.id}">
                Hapus
            </button>
            </div>

            <div class="mt-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <button type="button"
                class="qty-minus rounded-lg border border-gray-300 bg-white px-2 py-1 text-sm hover:bg-gray-100"
                data-id="${item.id}">-</button>

                <input type="number" min="1" step="1"
                class="qty-input w-16 rounded-lg border border-gray-300 bg-white p-1.5 text-sm text-center"
                data-id="${item.id}" value="${item.qty}">

                <button type="button"
                class="qty-plus rounded-lg border border-gray-300 bg-white px-2 py-1 text-sm hover:bg-gray-100"
                data-id="${item.id}">+</button>
            </div>

            <div class="text-sm font-semibold text-gray-900">Rp ${formatIDR(line)}</div>
            </div>
        `;
        cartList.appendChild(row);

        const inputMenu = document.createElement('input');
        inputMenu.type = 'hidden';
        inputMenu.name = `items[${index}][menu_id]`;
        inputMenu.value = item.id;

        const inputQty = document.createElement('input');
        inputQty.type = 'hidden';
        inputQty.name = `items[${index}][qty]`;
        inputQty.value = item.qty;

        cartInputs.appendChild(inputMenu);
        cartInputs.appendChild(inputQty);

        index++;
        });

        cartTotalEl.textContent = formatIDR(total);

        cartList.querySelectorAll('.remove-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            delete cart[btn.dataset.id];
            recalc();
        });
        });

        cartList.querySelectorAll('.qty-plus').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            cart[id].qty += 1;
            recalc();
        });
        });

        cartList.querySelectorAll('.qty-minus').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            cart[id].qty = Math.max(1, cart[id].qty - 1);
            recalc();
        });
        });

        cartList.querySelectorAll('.qty-input').forEach((inp) => {
        inp.addEventListener('input', () => {
            const id = inp.dataset.id;
            const v = parseInt(inp.value || '1', 10);
            cart[id].qty = isNaN(v) ? 1 : Math.max(1, v);
            recalc();
        });
        inp.addEventListener('change', () => {
            const id = inp.dataset.id;
            const v = parseInt(inp.value || '1', 10);
            cart[id].qty = isNaN(v) ? 1 : Math.max(1, v);
            recalc();
        });
        });
    }

    addButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const price = parseFloat(btn.dataset.price);

        if (!cart[id]) {
            cart[id] = { id, name, price, qty: 1 };
        } else {
            cart[id].qty += 1;
        }

        recalc();
        });
    });

    if (btnSubmitCheckout) {
        btnSubmitCheckout.addEventListener('click', () => {
        if (cartCount() === 0) {
            openModal('modal-cart-empty');
            return;
        }

        if (confirmTotalEl) {
            confirmTotalEl.textContent = formatIDR(cartTotal());
        }

        openModal('modal-checkout-confirm');
        });
    }

    if (btnConfirmSubmit) {
        btnConfirmSubmit.addEventListener('click', () => {
        closeModal('modal-checkout-confirm');

        if (form) form.submit();
        });
    }

    recalc();
    })();
</script>
@endsection