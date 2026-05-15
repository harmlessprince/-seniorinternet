<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function onboarding()
    {
        return view('merchant.onboarding');
    }

    public function dashboard()
    {
        return view('merchant.dashboard');
    }

    public function quickLink()
    {
        return view('merchant.quick_link');
    }

    public function orders()
    {
        return view('merchant.orders');
    }

    public function orderDetails($id)
    {
        return view('merchant.order_details', compact('id'));
    }

    public function settings()
    {
        return view('merchant.settings');
    }
}
