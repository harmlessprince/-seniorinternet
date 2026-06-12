@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<div class="bg-white p-5 shadow-sm border-b border-gray-100 flex items-center space-x-3 z-10 sticky top-0">
    <a href="{{ route('shopsynch.orders.index') }}" class="text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h1 class="text-lg font-bold text-gray-900">Order {{ $id ?? 'ORD-123' }}</h1>
        <p class="text-xs text-gray-500">Today, 10:45 AM</p>
    </div>
    <div class="ml-auto">
        <span class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-1 rounded-full font-bold">Pending</span>
    </div>
</div>

<div x-data="{ orderStatus: 'pending' }" class="p-5 flex-1 pb-24 overflow-y-auto space-y-6">

    <!-- Item Summary -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-sm font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Order Items</h2>
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-500">Qty: 1</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
        </div>

        <div class="space-y-2 text-sm pt-4 border-t border-gray-100">
            <div class="flex justify-between text-gray-500">
                <span>Subtotal</span>
                <span>₦25,000</span>
            </div>
            <div class="flex justify-between text-gray-500">
                <span>Delivery (Lagos Mainland)</span>
                <span>₦2,500</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 text-base pt-2">
                <span>Total Paid</span>
                <span>₦27,500</span>
            </div>
        </div>
    </div>

    <!-- Customer & Logistics details (CRITICAL) -->
    <div class="bg-blue-50 p-5 rounded-xl border border-blue-100 relative overflow-hidden">
        <!-- Decorative icon background -->
        <svg class="absolute -right-4 -bottom-4 w-24 h-24 text-blue-100 opacity-50" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"></path></svg>

        <h2 class="text-sm font-bold text-blue-900 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Customer & Delivery Info
        </h2>

        <div class="space-y-4 relative z-10">
            <div>
                <p class="text-xs text-blue-600 uppercase font-semibold tracking-wider">Customer Name</p>
                <p class="text-lg font-bold text-gray-900">Emeka Johnson</p>
            </div>

            <div>
                <p class="text-xs text-blue-600 uppercase font-semibold tracking-wider">Phone Number</p>
                <div class="flex items-center space-x-2">
                    <p class="text-lg font-bold text-gray-900">0801 234 5678</p>
                    <a href="tel:08012345678" class="p-1.5 bg-white text-blue-600 rounded-md shadow-sm border border-blue-200 hover:bg-blue-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                    <a href="https://wa.me/2348012345678" target="_blank" class="p-1.5 bg-[#25D366] text-white rounded-md shadow-sm hover:bg-green-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>

            <div class="bg-white p-3 rounded-lg shadow-sm">
                <p class="text-xs text-blue-600 uppercase font-semibold tracking-wider mb-1">Full Address</p>
                <p class="text-gray-900 font-medium leading-relaxed">
                    14 Allen Avenue,<br>
                    Ikeja (Lagos Mainland),<br>
                    Lagos State.
                </p>
            </div>
        </div>
    </div>

    <!-- Actions Fixed at Bottom -->
    <div class="absolute bottom-6 left-5 right-5">
        <button x-show="orderStatus === 'pending'" @click="orderStatus = 'shipped'" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition-transform active:scale-95 text-lg flex justify-center items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Mark as Shipped
        </button>

        <div x-show="orderStatus === 'shipped'" class="w-full bg-green-100 text-green-800 font-bold py-4 rounded-xl shadow-sm text-center text-lg flex justify-center items-center" style="display: none;">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Order Marked as Shipped
        </div>
    </div>
</div>
@endsection
