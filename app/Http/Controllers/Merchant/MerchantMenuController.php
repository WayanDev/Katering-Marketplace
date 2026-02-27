<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Merchant\StoreMenuRequest;
use App\Http\Requests\Merchant\UpdateMenuRequest;
use App\Menu\Contracts\MenuRepositoryInterface;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MerchantMenuController extends Controller
{
    public function __construct(private readonly MenuRepositoryInterface $menus) {}

    public function index(Request $request): View
    {
        $merchantId = $request->user()->id;

        $list = $this->menus->paginateByMerchant($merchantId, 10);

        return view('merchant.menus.index', compact('list'));
    }

    public function create(): View
    {
        return view('merchant.menus.create');
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $merchantId = $request->user()->id;

        $data = $request->validated();
        $data['merchant_id'] = $merchantId;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('menus', 'public');
        }

        $this->menus->create($data);

        return redirect()
            ->route('merchant.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Request $request, Menu $menu): View
    {
        $merchantId = $request->user()->id;

        $menuModel = $this->menus->findOwnedByMerchantOrFail($menu->id, $merchantId);

        return view('merchant.menus.edit', ['menu' => $menuModel]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $merchantId = $request->user()->id;

        $menuModel = $this->menus->findOwnedByMerchantOrFail($menu->id, $merchantId);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($menuModel->photo_path) {
                Storage::disk('public')->delete($menuModel->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('menus', 'public');
        }

        $this->menus->update($menuModel, $data);

        return redirect()
            ->route('merchant.menus.index')
            ->with('success', 'Menu berhasil diupdate.');
    }

    public function destroy(Request $request, Menu $menu): RedirectResponse
    {
        $merchantId = $request->user()->id;

        $menuModel = $this->menus->findOwnedByMerchantOrFail($menu->id, $merchantId);

        if ($menuModel->photo_path) {
            Storage::disk('public')->delete($menuModel->photo_path);
        }

        $this->menus->delete($menuModel);

        return redirect()
            ->route('merchant.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
