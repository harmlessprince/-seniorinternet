@extends('shopsynch.layout')

@section('title', 'ShopSynch - Payment Successful')

@section('content')
<div class="flex-grow flex flex-col bg-white">

    <div class="flex-grow flex flex-col items-center justify-center p-6 text-center">
        <!-- Celebratory Animation / Icon -->
        <div class="w-32 h-32 bg-green-50 rounded-full flex items-center justify-center mb-8 relative">
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-25"></div>
            <svg class="w-16 h-16 text-green-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">Payment Successful!</h1>

        <p class="text-lg text-gray-600 mb-8 max-w-sm">
            <strong class="text-gray-800">John's Sneakers</strong> has received your order and delivery details.
        </p>

        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 w-full max-w-sm mb-8 text-left shadow-sm">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Order Summary</h3>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-800 font-medium">AirForce 1 - Size 42</span>
                <span class="text-gray-900 font-bold">₦ 45,000</span>
            </div>
            <div class="flex justify-between items-center text-sm text-gray-500 pb-3 border-b border-gray-200 mb-3">
                <span>Delivery (Lekki / Island)</span>
                <span>₦ 4,000</span>
            </div>
            <div class="flex justify-between items-center text-lg">
                <span class="font-bold text-gray-800">Total Paid</span>
                <span class="font-bold text-indigo-600">₦ 49,000</span>
            </div>
        </div>

        <p class="text-sm text-gray-500 mb-8">
            A receipt has been sent to your email/WhatsApp.
        </p>
    </div>

    <!-- Bottom Action -->
    <div class="p-6 bg-white border-t border-gray-100">
        <a href="#" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-colors text-lg flex items-center justify-center">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Return to Chat
        </a>
    </div>
</div>
@endsection