<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Merchant\UpdateMerchantProfileRequest;
use App\Models\MerchantProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $merchant = $request->user(); 
        $profile = $merchant->merchantProfile;

        return view('merchant.profile.edit', compact('profile'));
    }

    public function update(UpdateMerchantProfileRequest $request): RedirectResponse
    {
        $merchant = $request->user();
        $data = $request->validated();

        MerchantProfile::updateOrCreate(
            ['user_id' => $merchant->id],
            $data
        );

        return back()->with('success', 'Profil merchant tersimpan.');
    }
}
