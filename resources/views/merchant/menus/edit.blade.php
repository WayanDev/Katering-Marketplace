@extends('layouts.app')
@section('title','Edit Menu')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

  <div class="flex flex-col gap-1">
    <h1 class="text-2xl font-bold text-gray-900">Edit Menu</h1>
    <p class="text-sm text-gray-500">Perbarui detail menu Anda.</p>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
    <div class="border-b border-gray-200 p-5 flex items-center justify-between gap-3">
      <div>
        <h2 class="text-lg font-semibold text-gray-900">Form Edit</h2>
      </div>

      @if($menu->photo_path)
        <img src="{{ asset('storage/'.$menu->photo_path) }}"
             class="w-14 h-14 rounded-xl object-cover ring-1 ring-gray-200"
             alt="Foto menu">
      @endif
    </div>

    <form method="POST" action="{{ route('merchant.menus.update', $menu->id) }}" enctype="multipart/form-data" class="p-5 space-y-5">
      @csrf
      @method('PATCH')

      <div>
        <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
          Nama Menu <span class="text-red-500">*</span>
        </label>
        <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          required>
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
          Deskripsi <span class="text-red-500">*</span>
        </label>
        <textarea id="description" name="description" rows="4"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          required>{{ old('description', $menu->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="price" class="block mb-2 text-sm font-medium text-gray-700">
          Harga <span class="text-red-500">*</span>
        </label>
        <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $menu->price) }}"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          required>
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="photo" class="block mb-2 text-sm font-medium text-gray-700">
          Ganti Foto (opsional)
        </label>
        <input type="file" id="photo" name="photo" accept="image/*"
          class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
        <p class="mt-1 text-xs text-gray-500">
          Jika tidak memilih file, foto lama tetap digunakan.
        </p>
        @error('photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="is_active" class="block mb-2 text-sm font-medium text-gray-700">
          Status <span class="text-red-500">*</span>
        </label>
        <select id="is_active" name="is_active"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
          required>
          <option value="1" {{ old('is_active', (string) $menu->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
          <option value="0" {{ old('is_active', (string) $menu->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('is_active') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-between sm:items-center">
        <a href="{{ route('merchant.menus.index') }}"
          class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200">
          Kembali
        </a>

        <div class="flex gap-2">
          <button type="submit"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
            Simpan Perubahan
          </button>
        </div>
      </div>

    </form>
  </div>
</div>
@endsection