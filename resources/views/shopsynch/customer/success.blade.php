@extends('shopsynch.layout')

@section('content')
<main class="flex-1 flex flex-col items-center justify-center p-6 text-center bg-white">

    <!-- Success Animation / Icon -->
    <div class="mb-8">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-gray-500">Kicks Store has received your order and delivery details.</p>
    </div>

    <!-- Receipt Summary -->
    <div class="w-full bg-gray-50 rounded-2xl p-6 border border-gray-100 mb-8 text-left">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Receipt</h3>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Item</span>
                <span class="font-medium text-gray-900">AirForce 1 - Size 42</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Total Paid</span>
                <span class="font-bold text-gray-900">₦29,000</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Ref</span>
                <span class="font-mono text-xs text-gray-600">TX-{{ strtoupper(Str::random(8)) }}</span>
            </div>
        </div>
    </div>

    <!-- Action -->
    <div class="w-full mt-auto">
        <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:bg-[#128C7E] transition-colors flex justify-center items-center text-lg mb-4">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Return to Chat
        </a>
        <p class="text-xs text-gray-400">Your receipt has also been sent to your WhatsApp.</p>
    </div>
</main>
@endsection