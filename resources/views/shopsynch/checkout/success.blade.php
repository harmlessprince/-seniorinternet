@extends('shopsynch.layout')

@section('content')
<div class="p-6 flex flex-col h-full bg-white relative overflow-hidden">
    <!-- Confetti Background (CSS based) -->
    <div class="absolute inset-0 pointer-events-none opacity-50 flex justify-center items-center">
        <div class="w-full h-full bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-green-50 via-white to-white"></div>
    </div>

    <div class="flex-1 flex flex-col items-center justify-center text-center z-10 space-y-6">

        <!-- Animated Success Icon -->
        <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto transform transition-all duration-700 ease-out"
                 :class="show ? 'scale-100 opacity-100' : 'scale-50 opacity-0'">
                <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
            <p class="text-gray-600 leading-relaxed max-w-[280px] mx-auto">
                <span class="font-bold text-gray-900">Jane's Kicks</span> has received your order and delivery details.
            </p>
        </div>

        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 w-full max-w-[280px] mx-auto">
            <p class="text-xs text-gray-500 mb-1">Order Reference</p>
            <p class="font-mono font-bold text-gray-900">ORD-126-XYZ</p>
            <p class="text-[10px] text-gray-400 mt-2">A receipt has been sent to your WhatsApp.</p>
        </div>
    </div>

    <!-- Action Button Fixed at Bottom -->
    <div class="mt-auto pt-8 pb-6 z-10 w-full px-5">
        <a href="https://wa.me/2348012345678?text=Hi,%20I%20just%20completed%20my%20payment%20for%20order%20ORD-126-XYZ" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-600 transition-transform active:scale-95 text-lg flex justify-center items-center">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Return to Chat
        </a>

        <p class="text-center mt-4 text-xs text-gray-400 flex items-center justify-center">
            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            Secured by ShopSynch
        </p>
    </div>
</div>
@endsection
