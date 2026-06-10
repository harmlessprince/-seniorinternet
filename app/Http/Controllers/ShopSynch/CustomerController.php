<?php

namespace App\Http\Controllers\ShopSynch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function checkout($link_id)
    {
        return view('shopsynch.customer.checkout', compact('link_id'));
    }

    public function success($link_id)
    {
        return view('shopsynch.customer.success', compact('link_id'));
    }
}
