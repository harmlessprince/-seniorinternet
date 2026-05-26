@extends('shopsynch.layouts.app')

@section('title', 'Order Details - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-24">
    <!-- Header -->
    <div class="bg-white p-6 border-b border-gray-100 flex items-center sticky top-0 z-10 shadow-sm">
        <a href="/shopsynch/orders" class="mr-4 text-gray-500 hover:text-black transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Order #1024</h1>
        <span class="ml-auto bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">New</span>
    </div>

    <div class="p-4 space-y-4 flex-1 overflow-y-auto">
        <!-- Item Summary -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Item Details</h2>
            <div class="flex items-start">
                <div class="w-16 h-16 bg-gray-100 rounded-lg mr-4 flex-shrink-0 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500 mt-1">Quantity: 1</p>
                    <p class="font-bold text-gray-800 mt-2">₦45,000</p>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Customer Details</h2>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 font-medium">Full Name</p>
                    <p class="font-bold text-gray-800 text-base mt-1">Ngozi Adeleke</p>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Phone Number</p>
                        <p class="font-bold text-gray-800 text-base mt-1">0801 234 5678</p>
                    </div>
                    <a href="tel:08012345678" class="w-10 h-10 bg-green-50 text-green-600 rounded-full flex items-center justify-center hover:bg-green-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">WhatsApp</p>
                        <p class="font-bold text-gray-800 text-base mt-1">0801 234 5678</p>
                    </div>
                    <a href="https://wa.me/2348012345678" target="_blank" class="w-10 h-10 bg-[#25D366] bg-opacity-10 text-[#25D366] rounded-full flex items-center justify-center hover:bg-opacity-20 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Delivery Address -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Delivery Address</h2>
            <p class="font-bold text-gray-800 text-base leading-relaxed">
                14b Admiralty Way,<br>
                Lekki Phase 1,<br>
                Lagos State.
            </p>
            <div class="mt-4 pt-4 border-t border-gray-50">
                <p class="text-xs text-gray-500 font-medium">Delivery Fee Paid</p>
                <p class="font-bold text-gray-800 mt-1">₦3,000 (Lekki Zone)</p>
            </div>
        </div>

        <!-- Total -->
        <div class="bg-black text-white p-5 rounded-xl shadow-md flex justify-between items-center">
            <span class="font-medium text-gray-300">Total Paid</span>
            <span class="font-bold text-2xl">₦48,000</span>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button class="w-full bg-black text-white font-bold py-4 px-4 rounded-lg shadow hover:bg-gray-800 transition">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
