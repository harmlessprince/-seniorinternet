@extends('shopsynch.layout')

@section('title', 'Payment Summary - ShopSynch')

@section('header')
    <a href="/customer/checkout" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-arrow-left"></i></a>
    <div class="flex-1 flex items-center justify-center">
        <i class="fa-solid fa-lock text-green-600 mr-2"></i>
        <span class="text-sm font-bold text-gray-500 uppercase tracking-widest">Payment Summary</span>
    </div>
    <div class="w-6"></div>
@endsection

@section('content')
<div class="p-5 space-y-6">

    <!-- Cost Breakdown -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-xs font-bold text-gray-400 mb-4 uppercase tracking-wider">Order Summary</h3>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between text-gray-600">
                <span>AirForce 1 - Size 42 (x1)</span>
                <span class="font-medium text-gray-800">₦25,000</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Delivery <span class="text-xs text-gray-400">(Ikeja, Lagos)</span></span>
                <span class="font-medium text-gray-800">₦2,500</span>
            </div>
        </div>

        <hr class="border-gray-100 mb-4 border-dashed border-2">

        <div class="flex justify-between items-end">
            <span class="text-gray-500 font-medium">Total to Pay</span>
            <span class="text-3xl font-black text-gray-900">₦27,500</span>
        </div>
    </div>

    <!-- Info Review -->
    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
        <div class="flex justify-between items-start mb-3">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Delivery Details</h3>
            <a href="/customer/checkout" class="text-xs font-bold text-green-600">Edit</a>
        </div>

        <p class="font-bold text-gray-800 mb-1">John Doe</p>
        <p class="text-gray-600 text-sm mb-1">0801 234 5678</p>
        <p class="text-gray-600 text-sm leading-snug">15 Allen Avenue, <br>Ikeja, Lagos State</p>
    </div>

    <!-- Trust Markers -->
    <div class="text-center pt-4">
        <p class="text-xs text-gray-500 font-medium mb-3">Guaranteed Safe & Secure Checkout</p>
        <div class="flex justify-center items-center gap-3">
            <div class="bg-white border border-gray-200 py-1.5 px-3 rounded-md shadow-sm text-xs font-bold text-[#0BA4DB] flex items-center">
                <i class="fa-solid fa-shield-halved mr-1"></i> Paystack
            </div>
            <div class="bg-white border border-gray-200 py-1.5 px-3 rounded-md shadow-sm text-xs font-bold text-[#F5A623] flex items-center">
                <i class="fa-solid fa-lock mr-1"></i> SSL Secured
            </div>
        </div>
    </div>

</div>
@endsection

@section('bottom_nav')
<div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 pb-8">
    <a href="/customer/success" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-4 rounded-xl shadow-2xl transition-transform active:scale-95 text-xl flex justify-center items-center gap-2">
        Pay ₦27,500 <i class="fa-solid fa-lock text-sm"></i>
    </a>
</div>
@endsection