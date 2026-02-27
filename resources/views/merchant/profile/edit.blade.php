@extends('layouts.app')
@section('title','Profil Merchant')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

  <div class="flex flex-col gap-1">
    <h1 class="text-2xl font-bold text-gray-900">Profil Merchant</h1>
    <p class="text-sm text-gray-500">Lengkapi informasi perusahaan katering Anda.</p>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">
    <div class="border-b border-gray-200 p-5">
      <h2 class="text-lg font-semibold text-gray-900">Informasi Perusahaan</h2>
      <p class="text-sm text-gray-500">Data ini akan tampil saat customer mencari katering.</p>
    </div>

    <form method="POST" action="{{ route('merchant.profile.update') }}" class="p-5 space-y-5">
      @csrf
      @method('PATCH')

      <div>
        <label for="company_name" class="block mb-2 text-sm font-medium text-gray-700">
          Nama Perusahaan <span class="text-red-500">*</span>
        </label>
        <input
          type="text"
          id="company_name"
          name="company_name"
          value="{{ old('company_name', $profile->company_name ?? '') }}"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          placeholder="Contoh: PT Katering Nusantara"
          required
        >
        @error('company_name')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="address" class="block mb-2 text-sm font-medium text-gray-700">
          Alamat <span class="text-red-500">*</span>
        </label>
        <textarea
          id="address"
          name="address"
          rows="3"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          placeholder="Alamat lengkap perusahaan"
          required
        >{{ old('address', $profile->address ?? '') }}</textarea>
        @error('address')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="phone" class="block mb-2 text-sm font-medium text-gray-700">
          Nomor Telephone <span class="text-red-500">*</span>
        </label>
        <input
          type="text"
          id="phone"
          name="phone"
          value="{{ old('phone', $profile->phone ?? '') }}"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          placeholder="Contoh: 0812xxxxxxx"
          required
        >
        @error('phone')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
          Deskripsi (opsional)
        </label>
        <textarea
          id="description"
          name="description"
          rows="4"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          placeholder="Ceritakan singkat tentang katering Anda (jenis makanan, minimal order, dll.)"
        >{{ old('description', $profile->description ?? '') }}</textarea>
        @error('description')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <a href="{{ route('merchant.dashboard') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200">
          Batal
        </a>

        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">
          Simpan Profil
        </button>
      </div>
    </form>
  </div>

</div>
@endsection