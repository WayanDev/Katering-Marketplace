@extends('layouts.app')
@section('title','Cari Katering')

@section('content')
@php
  $keyword = $filters['keyword'] ?? '';
  $location = $filters['location'] ?? '';
@endphp

<div class="space-y-6">

  <div class="flex flex-col gap-2">
    <h1 class="text-2xl font-bold text-gray-900">Cari Katering</h1>
    <p class="text-sm text-gray-500">Cari perusahaan katering berdasarkan nama dan lokasi.</p>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">
    <form method="GET" action="{{ route('customer.search') }}" class="p-5">
      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div>
          <label for="keyword" class="block mb-2 text-sm font-medium text-gray-700">Kata kunci</label>
          <input id="keyword" name="keyword" value="{{ $keyword }}" placeholder="Nama katering..."
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div>
          <label for="location" class="block mb-2 text-sm font-medium text-gray-700">Lokasi</label>
          <input id="location" name="location" value="{{ $location }}" placeholder="Kota / alamat..."
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div class="flex items-end gap-2">
          <button type="submit"
            class="w-full inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition">
            Cari
          </button>
          <a href="{{ route('customer.search') }}"
             class="w-full inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition">
            Reset
          </a>
        </div>

      </div>
    </form>
  </div>

  <div class="flex items-center justify-between">
    <h2 class="text-lg font-semibold text-gray-900">Hasil</h2>
    <p class="text-sm text-gray-500">{{ $merchants->total() }} merchant ditemukan</p>
  </div>

  @if($merchants->count() === 0)
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-10 text-center">
      <div class="text-gray-700 font-medium">Tidak ada hasil.</div>
      <div class="text-sm text-gray-500 mt-1">Coba ubah kata kunci atau lokasi.</div>
    </div>
  @else
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 items-stretch">
      @foreach($merchants as $merchant)
        @php
          $mp = $merchant->merchantProfile;
          $name = $mp->company_name ?? $merchant->name;
          $addr = $mp->address ?? null;
          $phone = $mp->phone ?? null;
          $initials = strtoupper(substr($name,0,2));
        @endphp

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden hover:shadow-md transition flex flex-col">
          <div class="p-5 flex items-start gap-4">
            <div class="h-12 w-12 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold">
              {{ $initials }}
            </div>
            <div class="min-w-0">
              <h3 class="text-base font-semibold text-gray-900 truncate">{{ $name }}</h3>
              @if($addr)
                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $addr }}</p>
              @endif
              @if($phone)
                <p class="text-xs text-gray-400 mt-1">Kontak: {{ $phone }}</p>
              @endif
            </div>
          </div>

          <div class="mt-auto p-5 pt-0">
            <a href="{{ route('customer.checkout.form', $merchant->id) }}"
               class="w-full inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition">
              Lihat Menu
            </a>
          </div>
        </div>
      @endforeach
    </div>

    <div class="pt-2">
      {{ $merchants->links() }}
    </div>
  @endif

</div>
@endsection