<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RedirectController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        $user = Auth::user();

        return redirect()->route(
            $user->role === 'merchant'
                ? 'merchant.dashboard'
                : 'customer.dashboard'
        );
    }
}
