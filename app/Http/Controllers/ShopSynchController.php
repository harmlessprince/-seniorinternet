<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopSynchController extends Controller
{
    public function onboarding()
    {
        return view('shopsynch.onboarding');
    }

    public function dashboard()
    {
        return view('shopsynch.dashboard');
    }

    public function createLink()
    {
        return view('shopsynch.quick-link');
    }

    public function orders()
    {
        return view('shopsynch.orders');
    }

    public function orderDetails($id)
    {
        return view('shopsynch.order-details', compact('id'));
    }

    public function deliverySettings()
    {
        return view('shopsynch.delivery-settings');
    }

    public function checkout($id)
    {
        return view('shopsynch.checkout', compact('id'));
    }

    public function success($id)
    {
        return view('shopsynch.success', compact('id'));
    }
}
