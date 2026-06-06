<?php

namespace App\Http\Controllers\ShopSynch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopSynchController extends Controller
{
    // Merchant Flows
    public function onboarding()
    {
        return view('shopsynch.merchant.onboarding');
    }

    public function dashboard()
    {
        return view('shopsynch.merchant.dashboard');
    }

    public function createLink()
    {
        return view('shopsynch.merchant.create-link');
    }

    public function orders()
    {
        return view('shopsynch.merchant.orders');
    }

    public function orderDetails($id)
    {
        return view('shopsynch.merchant.order-details', compact('id'));
    }

    public function settings()
    {
        return view('shopsynch.merchant.settings');
    }

    // Customer Flows
    public function checkout($code)
    {
        return view('shopsynch.customer.checkout', compact('code'));
    }

    public function summary($code)
    {
        return view('shopsynch.customer.summary', compact('code'));
    }

    public function success($code)
    {
        return view('shopsynch.customer.success', compact('code'));
    }
}
