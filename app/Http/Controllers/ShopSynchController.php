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

    public function orderDetails($id)
    {
        return view('shopsynch.merchant.order-details', ['id' => $id]);
    }

    public function checkout($id)
    {
        return view('shopsynch.customer.checkout', ['id' => $id]);
    }
}
