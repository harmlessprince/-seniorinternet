<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopSynchController extends Controller
{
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
        return view('shopsynch.merchant.create_link');
    }

    public function orders()
    {
        return view('shopsynch.merchant.orders');
    }

    public function orderDetails($id = null)
    {
        return view('shopsynch.merchant.order_details', compact('id'));
    }

    public function settings()
    {
        return view('shopsynch.merchant.settings');
    }

    public function checkout($id = null)
    {
        return view('shopsynch.customer.checkout', compact('id'));
    }
}
