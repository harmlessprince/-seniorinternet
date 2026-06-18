@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col items-center justify-center p-6 text-center h-full bg-white relative">
    <!-- Confetti Background (Simple CSS implementation) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-50 z-0">
        <div class="absolute top-10 left-10 w-3 h-3 bg-red-400 rounded-full animate-bounce"></div>
        <div class="absolute top-20 right-20 w-3 h-3 bg-blue-400 rounded-full animate-ping"></div>
        <div class="absolute bottom-40 left-20 w-3 h-3 bg-yellow-400 rounded-full animate-pulse"></div>
        <div class="absolute top-40 right-10 w-3 h-3 bg-green-400 rounded-full animate-bounce" style="animation-delay: 0.5s;"></div>
    </div>

    <!-- Success Content -->
    <div class="relative z-10 w-full max-w-sm">
        <!-- Big Checkmark -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner">
            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center shadow-lg transform transition-transform duration-500 scale-100">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-gray-500 mb-8 text-lg">
            <span class="font-bold text-gray-900">John's Store</span> has received your order and delivery details.
        </p>

        <!-- Receipt Card -->
        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-8 text-left shadow-sm">
            <p class="text-sm text-gray-500 mb-3">Order Receipt</p>
            <div class="flex justify-between items-center mb-2">
                <span class="font-medium text-gray-900">AirForce 1 - Size 42 (x1)</span>
                <span class="text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between items-center mb-4 text-sm text-gray-500">
                <span>Delivery (Ikeja)</span>
                <span>₦2,500</span>
            </div>
            <div class="border-t border-gray-200 pt-3 flex justify-between items-center font-bold text-gray-900">
                <span>Total Paid</span>
                <span class="text-green-600 text-lg">₦27,500</span>
            </div>
        </div>

        <!-- Action -->
        <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#128C7E] flex items-center justify-center space-x-2 text-lg transition-colors">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span>Return to WhatsApp</span>
        </a>

        <p class="text-xs text-gray-400 mt-6">A receipt has been sent to your WhatsApp.</p>
    </div>
</div>
@endsection
