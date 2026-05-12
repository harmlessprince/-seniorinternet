@extends('layouts.app')

@section('content')
<!-- Minimal Header -->
<div class="bg-white px-4 py-3 border-b border-gray-100 flex items-center justify-center sticky top-0 z-10">
    <div class="font-bold text-gray-800 text-lg tracking-tight">Kicks by Ken</div>
</div>

<div class="min-h-[80vh] flex flex-col items-center justify-center p-6 text-center">

    <!-- Animated Success Checkmark -->
    <div class="mb-8">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 relative">
            <!-- Ping animation behind -->
            <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-75"></div>
            <svg class="w-12 h-12 text-green-600 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-gray-600">Your order for <span class="font-bold text-gray-800">AirForce 1 - Size 42</span> has been placed.</p>
    </div>

    <!-- Receipt Card -->
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-sm border border-gray-100 p-6 mb-8 text-left">
        <div class="border-b border-dashed border-gray-200 pb-4 mb-4">
            <p class="text-sm text-gray-500 mb-1">Amount Paid</p>
            <p class="text-3xl font-bold text-gray-900">₦37,500</p>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Order Ref:</span>
                <span class="font-mono font-medium text-gray-900">KKS-9A4B2</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Date:</span>
                <span class="font-medium text-gray-900">Today, 2:45 PM</span>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-600 text-center">
                Kicks by Ken has received your delivery details and will contact you shortly.
            </p>
        </div>
    </div>

    <!-- Actions -->
    <div class="w-full max-w-sm space-y-3">
        <!-- Deep link to WhatsApp (simulated) -->
        <a href="https://wa.me/2348000000000" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-green-500 hover:bg-green-600 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Return to WhatsApp Chat
        </a>
        <a href="/" class="w-full flex justify-center items-center py-4 px-4 text-sm font-medium text-gray-500 hover:text-gray-800 transition-colors">
            Powered by ShopSynch
        </a>
    </div>
</div>
@endsection
