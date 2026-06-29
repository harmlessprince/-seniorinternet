@extends('shopsynch.layout')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-white p-6 relative">

    <!-- Decorative background blobs -->
    <div class="absolute top-0 left-0 w-full h-64 bg-green-50 rounded-b-[50%] -z-10 transform scale-150 origin-top"></div>

    <div class="w-full max-w-sm text-center">
        <!-- Success Animation/Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8 shadow-[0_0_0_10px_rgba(220,252,231,0.5)]">
            <i class="fa-solid fa-check text-5xl text-green-500"></i>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Payment Successful!</h1>

        <p class="text-gray-600 text-lg mb-8 leading-relaxed">
            <span class="font-bold text-gray-900">Vendor's Store</span> has received your order and delivery details.
        </p>

        <!-- Receipt Card -->
        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-10 text-left">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Order Receipt</p>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600 font-medium">Amount Paid</span>
                <span class="font-bold text-gray-900 text-lg">₦27,500</span>
            </div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600 font-medium">Ref</span>
                <span class="text-gray-900 font-mono text-sm">#SPY-98234</span>
            </div>
            <div class="flex justify-between items-center pt-2 mt-2 border-t border-gray-200 border-dashed">
                <span class="text-gray-600 font-medium">WhatsApp Receipt</span>
                <span class="text-green-600 font-medium text-sm flex items-center"><i class="fa-solid fa-check-double mr-1"></i> Sent</span>
            </div>
        </div>

        <!-- Return Action -->
        <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl text-lg hover:bg-[#128C7E] transition-colors flex items-center justify-center shadow-lg shadow-green-200">
            <i class="fa-brands fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </a>
    </div>
</div>
@endsection
