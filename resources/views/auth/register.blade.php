@extends('layouts.app')
@section('title','Register')

@section('content')
<div class="flex items-center justify-center min-h-screen ">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h1>
            <p class="text-sm text-gray-500">Daftar ke Marketplace Katering</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
                    Nama
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name"
                    value="{{ old('name') }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="Nama lengkap"
                    required
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                    Email
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email"
                    value="{{ old('email') }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="nama@email.com"
                    required
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block mb-2 text-sm font-medium text-gray-700">
                    Password
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-700">
                    Konfirmasi Password
                </label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <div>
                <label for="role" class="block mb-2 text-sm font-medium text-gray-700">
                    Daftar Sebagai
                </label>
                <select 
                    name="role" 
                    id="role"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    required
                >
                    <option value="">-- Pilih Role --</option>
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                        Kantor (Customer)
                    </option>
                    <option value="merchant" {{ old('role') == 'merchant' ? 'selected' : '' }}>
                        Katering (Merchant)
                    </option>
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button 
                type="submit"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 
                       focus:outline-none focus:ring-blue-300 font-medium rounded-lg 
                       text-sm px-5 py-2.5 text-center transition duration-200"
            >
                Daftar
            </button>

            <p class="text-sm text-center text-gray-500 mt-4">
                Sudah punya akun?
                <a href="{{ route('login.form') }}" 
                   class="text-blue-600 hover:underline font-medium">
                   Login di sini
                </a>
            </p>
        </form>
    </div>
</div>
@endsection