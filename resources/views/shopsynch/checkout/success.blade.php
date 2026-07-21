@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col items-center justify-center p-6 bg-gray-50 min-h-screen">

    <!-- Celebratory Animation / Icon -->
    <div class="mb-8 relative">
        <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-75"></div>
        <div class="relative w-24 h-24 bg-green-500 rounded-full flex items-center justify-center text-white text-5xl shadow-lg border-4 border-white">
            <i class="fas fa-check"></i>
        </div>
    </div>

    <!-- Success Message -->
    <div class="text-center space-y-3 mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900">Payment Successful!</h1>
        <p class="text-gray-600 text-lg px-4">
            <span class="font-semibold text-gray-900">John's Sneakers</span> has received your order and delivery details.
        </p>
    </div>

    <!-- Receipt Card -->
    <div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10">
        <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-4">
            <span class="text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-900 text-xl">₦ 27,000</span>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Item</span>
                <span class="font-medium text-gray-900">AirForce 1 - Size 42</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Reference</span>
                <span class="font-mono text-gray-900 bg-gray-50 px-2 py-0.5 rounded">#ORD-XYZ123</span>
            </div>
        </div>

        <div class="mt-6 text-center text-xs text-gray-400 flex items-center justify-center">
            <i class="fas fa-receipt mr-1"></i> A receipt has been sent to your WhatsApp
        </div>
    </div>

    <!-- Return Action -->
    <div class="w-full space-y-4">
        <!-- Deep link back to WhatsApp -->
        <a href="https://wa.me/" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl shadow-md transition flex justify-center items-center text-lg">
            <i class="fab fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </a>

        <p class="text-center text-xs text-gray-400 mt-4">
            Powered securely by <span class="font-semibold text-gray-600">ShopSynch</span>
        </p>
    </div>

</div>
@endsection