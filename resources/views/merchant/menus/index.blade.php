@extends('layouts.app')
@section('title','Menu Merchant')

@section('content')
<div class="space-y-6">

  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Menu Saya</h1>
      <p class="text-sm text-gray-500">Kelola daftar menu katering Anda.</p>
    </div>

    <a href="{{ route('merchant.menus.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
      + Tambah Menu
    </a>
  </div>

  <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">

    <div class="border-b border-gray-200 px-5 py-4 flex items-center justify-between">
      <div class="text-sm text-gray-600">
        Total: <span class="font-semibold text-gray-900">{{ $list->total() }}</span> menu
      </div>
    </div>

    @if($list->count() === 0)
      <div class="p-6">
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-gray-700">
          Belum ada menu. Silakan tambahkan menu baru.
        </div>
      </div>
    @else
      <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
              <th class="px-6 py-3">Menu</th>
              <th class="px-6 py-3">Harga</th>
              <th class="px-6 py-3">Status</th>
              <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-200">
            @foreach($list as $m)
              <tr class="bg-white hover:bg-gray-50">
                <td class="px-6 py-4">
                  <div class="flex items-center gap-4">
                    @if($m->photo_path)
                      <img
                        src="{{ asset('storage/'.$m->photo_path) }}"
                        class="w-14 h-14 rounded-xl object-cover ring-1 ring-gray-200"
                        alt="Foto {{ $m->name }}"
                      >
                    @else
                      <div class="w-14 h-14 rounded-xl bg-gray-100 ring-1 ring-gray-200 flex items-center justify-center text-gray-500 text-xs">
                        No Img
                      </div>
                    @endif

                    <div class="min-w-0">
                      <div class="font-semibold text-gray-900 truncate">{{ $m->name }}</div>
                      @if($m->description)
                        <div class="mt-1 text-sm text-gray-600 line-clamp-2">
                          {{ \Illuminate\Support\Str::limit($m->description, 80) }}
                        </div>
                      @endif
                    </div>
                  </div>
                </td>

                <td class="px-6 py-4 text-gray-900 font-medium whitespace-nowrap">
                  Rp {{ number_format($m->price, 0, ',', '.') }}
                </td>

                <td class="px-6 py-4">
                  @if($m->is_active)
                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-800">
                      Aktif
                    </span>
                  @else
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-800">
                      Nonaktif
                    </span>
                  @endif
                </td>

                <td class="px-6 py-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('merchant.menus.edit',$m->id) }}"
                       class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200">
                      Edit
                    </a>

                    <button type="button"
                      class="inline-flex items-center rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 focus:ring-4 focus:ring-red-300"
                      data-modal-target="deleteMenuModal"
                      data-modal-toggle="deleteMenuModal"
                      data-delete-url="{{ route('merchant.menus.destroy', $m->id) }}"
                      data-delete-name="{{ $m->name }}">
                      Hapus
                    </button>
                  </div>
                </td>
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

{{-- Modal Delete --}}
<div id="deleteMenuModal" tabindex="-1" aria-hidden="true"
  class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
  <div class="relative p-4 w-full max-w-md max-h-full">
    <div class="relative bg-white rounded-2xl shadow-lg ring-1 ring-gray-200">
      <button type="button"
        class="absolute top-3 end-3 text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center"
        data-modal-hide="deleteMenuModal">
        <span class="sr-only">Close modal</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
      </button>

      <div class="p-6 text-center">
        <div class="mx-auto mb-4 w-12 h-12 rounded-full bg-red-50 flex items-center justify-center">
          <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v4m0 4h.01M10 3h4l1 2h5v2H4V5h5l1-2Zm-4 6h12l-1 12H7L6 9Z"/>
          </svg>
        </div>

        <h3 class="mb-2 text-lg font-semibold text-gray-900">Hapus Menu?</h3>
        <p class="mb-5 text-sm text-gray-600">
          Kamu akan menghapus <span id="deleteMenuName" class="font-semibold text-gray-900">menu</span>.
          Tindakan ini tidak bisa dibatalkan.
        </p>

        <form id="deleteMenuForm" method="POST" action="#">
          @csrf
          @method('DELETE')

          <div class="flex items-center justify-center gap-2">
            <button type="button"
              class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200"
              data-modal-hide="deleteMenuModal">
              Batal
            </button>

            <button type="submit"
              class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:ring-4 focus:ring-red-300">
              Ya, Hapus
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-delete-url]');
    if (!btn) return;

    const url = btn.getAttribute('data-delete-url');
    const name = btn.getAttribute('data-delete-name') || 'menu ini';

    const form = document.getElementById('deleteMenuForm');
    const label = document.getElementById('deleteMenuName');

    if (form) form.setAttribute('action', url);
    if (label) label.textContent = name;
  });
</script>
@endsection