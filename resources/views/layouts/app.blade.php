<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Marketplace Katering')</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">
  <nav class="bg-white border-b border-gray-200">
    @php
      $user = request()->user();

      $initials = '';
      if ($user) {
        $parts = preg_split('/\s+/', trim($user->name));
        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
        $initials = $initials ?: strtoupper(substr($user->name, 0, 2));
      }
    @endphp

    <div class="max-w-7xl mx-auto px-4 py-3">
      <div class="flex flex-wrap items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
          <span class="text-xl font-bold text-gray-900 whitespace-nowrap">Marketplace Katering</span>
        </a>

        <div class="flex items-center gap-2 md:order-2">
          @auth
            <button type="button"
              class="flex items-center gap-3 rounded-full focus:outline-none focus:ring-4 focus:ring-gray-200"
              id="user-menu-button"
              aria-expanded="false"
              data-dropdown-toggle="user-dropdown"
              data-dropdown-placement="bottom-end">

              <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-sm font-semibold text-white ring-2 ring-gray-200">
                {{ $initials }}
              </span>

              <div class="hidden md:flex flex-col items-start leading-tight">
                <span class="text-sm font-semibold text-gray-900">{{ $user->name }}</span>
                <span class="text-xs text-gray-500 capitalize">{{ $user->role }}</span>
              </div>

              <svg class="w-4 h-4 text-gray-500 hidden md:block" aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m1 1 4 4 4-4"/>
              </svg>
            </button>

            <div id="user-dropdown"
              class="z-50 hidden my-4 w-60 text-base list-none bg-white divide-y divide-gray-100 rounded-xl shadow-lg ring-1 ring-gray-200">
              <div class="px-4 py-3">
                <span class="block text-sm font-semibold text-gray-900">{{ $user->name }}</span>
                <span class="block text-sm text-gray-500 truncate">{{ $user->email }}</span>
              </div>

              <ul class="py-2">
                @if($user->role === 'merchant')
                  <li>
                    <a href="{{ route('merchant.dashboard') }}"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      Dashboard Merchant
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('merchant.menus.index') }}"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      Kelola Menu
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('merchant.orders.index') }}"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      Orders
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('merchant.profile.edit') }}"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      Profil Merchant
                    </a>
                  </li>
                @else
                  <li>
                    <a href="{{ route('customer.dashboard') }}"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      Dashboard Customer
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('customer.search') }}"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      Cari Katering
                    </a>
                  </li>
                @endif
              </ul>

              <div class="py-2">
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    Logout
                  </button>
                </form>
              </div>
            </div>
          @endauth

          {{-- <button data-collapse-toggle="navbar-main" type="button"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
            aria-controls="navbar-main" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M1 1h15M1 7h15M1 13h15" />
            </svg>
          </button> --}}
        </div>
      </div>
    </div>
  </nav>

  <main class="flex-1 w-full">
    <div class="max-w-7xl mx-auto px-4 py-6">
      @if(session('success'))
        <div class="mb-4 flex items-center p-4 text-green-800 border border-green-200 rounded-lg bg-green-50" role="alert">
          <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.7 7.3-4.2 4.6a1 1 0 0 1-1.4.1L6.3 11a1 1 0 1 1 1.4-1.4l1.1 1.1 3.5-3.8a1 1 0 1 1 1.4 1Z"/>
          </svg>
          <span class="sr-only">Success</span>
          <div class="ms-3 text-sm font-medium">
            {{ session('success') }}
          </div>
        </div>
      @endif

      @if($errors->any())
        <div class="mb-4 p-4 text-red-800 border border-red-200 rounded-lg bg-red-50" role="alert">
          <div class="font-medium mb-2">Terjadi kesalahan:</div>
          <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  <footer class="border-t border-gray-200 bg-white">
    <div class="max-w-7xl mx-auto px-4 py-4 text-sm text-gray-500 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
      <span>© {{ date('Y') }} Marketplace Katering</span>
    </div>
  </footer>
</body>
</html>