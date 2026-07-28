@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col items-center justify-center p-6 bg-white min-h-screen">

    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 relative">
        <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
        <i class="fas fa-check text-5xl text-green-500 relative z-10"></i>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-4 text-center">Payment Successful!</h1>

    <p class="text-center text-gray-600 mb-8 max-w-xs leading-relaxed">
        <span class="font-bold text-gray-900">Jules Kicks</span> has received your order and delivery details.
    </p>

    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 mb-8 w-full">
        <p class="text-sm text-gray-500 text-center mb-2">Order Reference</p>
        <p class="font-mono font-bold text-center text-lg text-gray-900">SHP-9A8B7C6</p>
    </div>

    <a href="https://wa.me/2348012345678" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl flex justify-center items-center text-lg shadow-md hover:bg-[#20bd5a] transition">
        <i class="fab fa-whatsapp mr-2 text-xl"></i> Return to Chat
    </a>

    <p class="text-xs text-gray-400 text-center mt-6">
        An automated receipt will be sent to you shortly.
    </p>

</div>
@endsection
