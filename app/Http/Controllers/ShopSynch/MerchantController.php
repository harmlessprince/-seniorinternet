<?php

namespace App\Http\Controllers\ShopSynch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function onboarding()
    {
        return view('shopsynch.merchant.onboarding');
    }

    public function dashboard()
    {
        return view('shopsynch.merchant.dashboard');
    }

    public function orders()
    {
        return view('shopsynch.merchant.orders');
    }

    public function deliverySettings()
    {
        return view('shopsynch.merchant.delivery');
    }
}
