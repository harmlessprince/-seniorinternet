<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function checkout($id)
    {
        return view('customer.checkout', compact('id'));
    }

    public function success()
    {
        return view('customer.success');
    }
}
