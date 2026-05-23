@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('header')
    <a href="{{ url('/shopsynch/orders') }}" class="text-gray-500 hover:text-gray-900 flex items-center">
        <ion-icon name="arrow-back-outline" class="text-xl"></ion-icon>
    </a>
    <h1 class="text-xl font-bold text-gray-900 absolute left-1/2 transform -translate-x-1/2">Order #1042</h1>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<!-- Status Banner -->
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-6 flex items-center">
    <div class="h-8 w-8 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 mr-3 flex-shrink-0">
        <ion-icon name="time"></ion-icon>
    </div>
    <div>
        <p class="text-sm font-bold text-yellow-800">Pending Fulfillment</p>
        <p class="text-xs text-yellow-600">Paid today at 2:30 PM</p>
    </div>
</div>

<!-- Item Details -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Items</h2>
    <div class="flex justify-between items-center mb-2">
        <div class="flex items-center">
            <div class="h-12 w-12 rounded bg-gray-100 flex items-center justify-center text-gray-500 mr-3 flex-shrink-0">
                <ion-icon name="shirt-outline" class="text-xl"></ion-icon>
            </div>
            <div>
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-500">Qty: 1</p>
            </div>
        </div>
        <p class="font-bold">₦45,000</p>
    </div>
    <div class="border-t border-gray-100 mt-3 pt-3 flex justify-between text-sm">
        <span class="text-gray-500">Delivery Fee</span>
        <span class="font-medium">₦2,500</span>
    </div>
    <div class="flex justify-between text-base font-bold mt-2">
        <span>Total Paid</span>
        <span class="text-blue-600">₦47,500</span>
    </div>
</div>

<!-- Customer & Delivery Info -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Delivery Information</h2>

    <div class="space-y-4">
        <div class="flex items-start">
            <ion-icon name="person-outline" class="text-gray-400 mt-0.5 mr-3"></ion-icon>
            <div>
                <p class="text-xs text-gray-500">Customer Name</p>
                <p class="font-medium text-gray-900">Chinedu Okafor</p>
            </div>
        </div>

        <div class="flex items-start">
            <ion-icon name="call-outline" class="text-gray-400 mt-0.5 mr-3"></ion-icon>
            <div>
                <p class="text-xs text-gray-500">Phone Number</p>
                <p class="font-medium text-gray-900 flex items-center">
                    08012345678
                    <a href="tel:08012345678" class="ml-2 text-blue-600 hover:text-blue-800 bg-blue-50 p-1 rounded">
                        <ion-icon name="call"></ion-icon>
                    </a>
                    <a href="#" class="ml-1 text-green-600 hover:text-green-800 bg-green-50 p-1 rounded">
                        <ion-icon name="logo-whatsapp"></ion-icon>
                    </a>
                </p>
            </div>
        </div>

        <div class="flex items-start">
            <ion-icon name="location-outline" class="text-gray-400 mt-0.5 mr-3 text-lg"></ion-icon>
            <div>
                <p class="text-xs text-gray-500">Full Address</p>
                <p class="font-medium text-gray-900 leading-tight bg-gray-50 p-2 rounded border border-gray-100 mt-1">
                    14 Admiralty Way,<br>
                    Lekki Phase 1,<br>
                    Lagos State.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="space-y-3">
    <button onclick="markAsShipped()" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700">
        <ion-icon name="cube-outline" class="mr-2 text-2xl"></ion-icon>
        Mark as Shipped
    </button>
    <button class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-xl shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50">
        Contact Customer
    </button>
</div>

@endsection

@push('scripts')
<script>
    function markAsShipped() {
        if(confirm("Are you sure you want to mark this order as shipped? This will notify the customer.")) {
            alert("Order marked as shipped!");
            window.location.href = "{{ url('/shopsynch/orders') }}";
        }
    }
</script>
@endpush