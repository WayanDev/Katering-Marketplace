<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Menu\Contracts\MenuRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(private MenuRepositoryInterface $menus) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'keyword'  => ['nullable','string','max:100'],
            'location' => ['nullable','string','max:100'],
        ]);

        $filters = [
            'keyword'  => trim($validated['keyword'] ?? ''),
            'location' => trim($validated['location'] ?? ''),
        ];

        $merchants = $this->menus->searchMerchants($filters, 12);

        return view('customer.search.index', [
            'merchants' => $merchants,
            'filters'   => $filters,
        ]);
    }
}
