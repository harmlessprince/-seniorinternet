@extends('layouts.shopsynch')

@section('content')
<div class="flex-1 bg-gray-900 flex flex-col items-center justify-center p-6 text-white relative">

    <!-- Close Button -->
    <a href="{{ route('dashboard') }}" class="absolute top-6 right-6 text-gray-400 hover:text-white">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </a>

    <!-- Success Animation/Icon -->
    <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center mb-8 shadow-[0_0_40px_rgba(34,197,94,0.4)]">
        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
    </div>

    <h1 class="text-3xl font-extrabold mb-2 text-center">Link Ready!</h1>
    <p class="text-gray-400 text-center mb-8 text-lg">Send this to your customer to get paid.</p>

    <!-- The Link Box -->
    <div class="bg-gray-800 rounded-2xl p-4 w-full border border-gray-700 flex items-center justify-between mb-8">
        <span class="text-blue-400 font-mono text-lg truncate pr-4">shopsyn.ch/p/xyz123</span>
        <button onclick="copyToClipboard()" class="bg-gray-700 hover:bg-gray-600 p-3 rounded-xl transition-colors flex-shrink-0 relative group">
            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
            <span id="copy_tooltip" class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-white text-black text-xs font-bold px-2 py-1 rounded opacity-0 transition-opacity">Copied!</span>
        </button>
    </div>

    <!-- Actions -->
    <div class="w-full space-y-4">
        <a href="{{ route('customer.product') }}" target="_blank" class="w-full flex items-center justify-center py-4 px-4 rounded-xl text-lg font-bold text-white bg-[#25D366] hover:bg-[#1ebd5c] transition-colors shadow-lg">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Share on WhatsApp
        </a>
        <a href="{{ route('dashboard') }}" class="w-full flex items-center justify-center py-4 px-4 rounded-xl text-lg font-bold text-gray-300 bg-transparent border border-gray-700 hover:bg-gray-800 transition-colors">
            Back to Dashboard
        </a>
    </div>
</div>

<script>
    function copyToClipboard() {
        // In a real app we'd copy the actual link value
        const tooltip = document.getElementById('copy_tooltip');
        tooltip.classList.remove('opacity-0');
        setTimeout(() => {
            tooltip.classList.add('opacity-0');
        }, 2000);
    }
</script>
@endsection
