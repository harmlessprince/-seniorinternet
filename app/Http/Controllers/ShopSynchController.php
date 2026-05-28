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

    public function orders()
    {
        return view('shopsynch.orders');
    }

    public function orderDetails()
    {
        return view('shopsynch.order_details');
    }

    public function settings()
    {
        return view('shopsynch.settings');
    }

    public function paymentLink()
    {
        return view('shopsynch.payment_link');
    }
}
