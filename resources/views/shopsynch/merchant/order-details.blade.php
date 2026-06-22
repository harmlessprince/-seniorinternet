@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative bg-gray-50 pb-24" x-data="{ status: 'pending' }">
    <!-- Header -->
    <div class="bg-white p-5 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.orders') }}" class="mr-4 text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #1024</h1>
    </div>

    <div class="p-5 space-y-6">

        <!-- Status Banner -->
        <div class="bg-orange-100 border border-orange-200 rounded-xl p-4 flex items-start" x-show="status === 'pending'">
            <div class="text-orange-500 mt-0.5 mr-3 text-lg"><i class="fas fa-box-open"></i></div>
            <div>
                <h3 class="font-bold text-orange-800">Pending Fulfillment</h3>
                <p class="text-sm text-orange-700">Customer has paid. Please prepare for delivery.</p>
            </div>
        </div>

        <div class="bg-blue-100 border border-blue-200 rounded-xl p-4 flex items-start" x-show="status === 'shipped'" style="display: none;">
            <div class="text-blue-500 mt-0.5 mr-3 text-lg"><i class="fas fa-truck"></i></div>
            <div>
                <h3 class="font-bold text-blue-800">Shipped</h3>
                <p class="text-sm text-blue-700">Order is on its way to the customer.</p>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Order Summary</h3>

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h4 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h4>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <span class="font-bold text-gray-800">₦45,000</span>
            </div>

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h4 class="font-medium text-gray-700">Delivery Fee</h4>
                    <p class="text-xs text-gray-500">Lagos Mainland</p>
                </div>
                <span class="font-bold text-gray-800">₦2,500</span>
            </div>

            <div class="flex justify-between items-center border-t border-gray-100 pt-4 mt-2">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="text-2xl font-bold text-green-600">₦47,500</span>
            </div>
        </div>

        <!-- Customer & Logistics Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Customer & Delivery</h3>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Customer Name</p>
                    <p class="font-bold text-gray-900 flex items-center">
                        <i class="far fa-user text-gray-400 mr-2"></i> Adeola Olatunji
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Phone Number</p>
                    <div class="flex justify-between items-center">
                        <p class="font-bold text-gray-900 flex items-center">
                            <i class="fas fa-phone-alt text-gray-400 mr-2"></i> +234 801 234 5678
                        </p>
                        <a href="tel:+2348012345678" class="text-blue-600 bg-blue-50 px-3 py-1 rounded-full text-sm font-medium hover:bg-blue-100">Call</a>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <p class="text-gray-800 font-medium leading-relaxed">
                            14 Herbert Macaulay Way,<br>
                            Yaba, Lagos State.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Sticky Bottom Action -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20" x-show="status === 'pending'">
        <button @click="status = 'shipped'" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition-colors flex items-center justify-center text-lg">
            <i class="fas fa-truck-fast mr-2"></i> Mark as Shipped
        </button>
    </div>
</div>
@endsection
