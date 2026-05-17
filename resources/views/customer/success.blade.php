@extends('layouts.customer')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen px-6 py-12 text-center bg-white">

    <!-- Success Animation / Icon -->
    <div class="h-24 w-24 bg-green-100 rounded-full flex items-center justify-center mb-6 shadow-sm border-4 border-green-50">
        <i class="fas fa-check text-5xl text-green-500"></i>
    </div>

    <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Payment Successful!</h1>
    <p class="text-gray-500 text-base mb-8 px-4">
        <strong class="text-gray-800">Adebayo Kicks</strong> has received your order and delivery details.
    </p>

    <!-- Receipt Card -->
    <div class="w-full bg-gray-50 rounded-xl p-5 border border-gray-100 mb-8 text-left">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Receipt Summary</h3>

        <div class="space-y-3">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-bold text-gray-800">AirForce 1 - Size 42 (x1)</p>
                    <p class="text-xs text-gray-500">Ref: ORD-987654</p>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>

            <div class="flex justify-between items-start border-t border-gray-200 pt-3">
                <p class="text-sm text-gray-600">Delivery Fee (Lekki)</p>
                <p class="font-bold text-gray-900">₦4,000</p>
            </div>

            <div class="flex justify-between items-start border-t border-gray-200 pt-3">
                <p class="text-base font-bold text-gray-900">Total Paid</p>
                <p class="text-lg font-extrabold text-green-600">₦29,000</p>
            </div>
        </div>
    </div>

    <div class="w-full space-y-4">
        <a href="#" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-green-500 hover:bg-green-600 focus:outline-none transition duration-150">
            <i class="fab fa-whatsapp mr-2 text-2xl"></i> Return to Chat
        </a>

        <p class="text-xs text-gray-400 mt-4">
            A receipt has been sent to your WhatsApp/Email. <br> Powered by <strong class="text-gray-500">ShopSynch</strong>.
        </p>
    </div>
</div>
@endsection