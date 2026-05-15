@extends('layouts.shopsynch')

@section('title', '| Payment Successful')

@section('content')
<div class="px-6 py-12 bg-white min-h-screen flex flex-col items-center justify-center text-center relative overflow-hidden">
    <!-- Confetti / Decoration Background (Abstract) -->
    <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-green-50 to-white opacity-50 z-0"></div>

    <div class="z-10 w-full">
        <!-- Animated Checkmark -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border-4 border-white relative">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>

            <!-- Simple pulse ring -->
            <div class="absolute inset-0 rounded-full border-4 border-green-400 opacity-20 animate-ping"></div>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-gray-600 mb-8 max-w-[250px] mx-auto text-sm leading-relaxed">
            <strong class="text-gray-800">John's Store</strong> has received your order and delivery details.
        </p>

        <!-- Receipt Card -->
        <div class="bg-gray-50 rounded-2xl p-5 mb-8 text-left border border-gray-100 shadow-sm mx-auto max-w-[300px]">
            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-3">Order Summary</p>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-700 text-sm">AirForce 1 - Size 42</span>
                <span class="font-medium text-gray-900 text-sm">₦45,000</span>
            </div>
            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-700 text-sm">Delivery (Lekki)</span>
                <span class="font-medium text-gray-900 text-sm">₦4,000</span>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-bold text-lg text-green-600">₦49,000</span>
            </div>
        </div>

        <!-- WhatsApp Return -->
        <button onclick="window.location.href='https://wa.me/'" class="w-full max-w-[300px] mx-auto flex items-center justify-center bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-600 transition active:scale-95 mb-4">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.463 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
            Return to Chat
        </button>

        <p class="text-xs text-gray-400">A receipt will be sent to your WhatsApp shortly.</p>
    </div>
</div>
@endsection