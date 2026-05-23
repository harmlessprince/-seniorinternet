@extends('shopsynch.layout')

@section('title', 'Payment Successful')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4">

    <!-- Success Animation / Icon -->
    <div class="h-24 w-24 rounded-full bg-green-100 flex items-center justify-center mb-6 shadow-sm border-4 border-white relative">
        <ion-icon name="checkmark-circle" class="text-6xl text-green-500"></ion-icon>
        <div class="absolute inset-0 rounded-full border-2 border-green-500 animate-ping opacity-20"></div>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>

    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-8 w-full">
        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
            <strong class="text-gray-900">Jane's Sneakers</strong> has received your order and delivery details.
        </p>

        <div class="bg-gray-50 rounded-lg p-3 text-left border border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wider font-bold mb-1">Receipt Summary</p>
            <div class="flex justify-between text-sm mb-1">
                <span>Amount Paid:</span>
                <span class="font-bold">₦47,500</span>
            </div>
            <div class="flex justify-between text-sm mb-1">
                <span>Order Ref:</span>
                <span class="font-mono text-gray-500">REF-8X9P2M</span>
            </div>
        </div>
    </div>

    <!-- Return Action -->
    <button onclick="returnToChat()" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-[#25D366] hover:bg-[#128C7E] transition-colors">
        <ion-icon name="logo-whatsapp" class="mr-2 text-2xl"></ion-icon>
        Return to WhatsApp Chat
    </button>

    <p class="text-xs text-gray-400 mt-6">
        A receipt has been sent to your WhatsApp.
    </p>

</div>
@endsection

@push('scripts')
<script>
    function returnToChat() {
        alert('Deep linking back to the WhatsApp conversation...');
        // window.location.href = "whatsapp://wa.me/2348012345678";
    }
</script>
@endpush