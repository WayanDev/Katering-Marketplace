@extends('layouts.app')
@section('title','Login')

@section('content')
<div class="flex items-center justify-center min-h-screen ">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Login Akun</h1>
            <p class="text-sm text-gray-500">Masuk ke Marketplace Katering</p>
        </div>

        <form method="POST" action="{{ route('login.auth') }}" class="space-y-5">
            @csrf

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
                    placeholder="••••••••"
                    required
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input 
                        id="remember" 
                        type="checkbox" 
                        name="remember"
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500"
                    >
                    <label for="remember" class="ml-2 text-sm text-gray-600">
                        Remember me
                    </label>
                </div>
            </div>

            <button 
                type="submit"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 
                       focus:outline-none focus:ring-blue-300 font-medium rounded-lg 
                       text-sm px-5 py-2.5 text-center transition duration-200"
            >
                Masuk
            </button>

            <p class="text-sm text-center text-gray-500 mt-4">
                Belum punya akun?
                <a href="{{ route('register.form') }}" 
                   class="text-blue-600 hover:underline font-medium">
                   Daftar di sini
                </a>
            </p>

        </form>
    </div>
</div>
@endsection