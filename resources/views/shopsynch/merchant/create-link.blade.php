@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<!-- Header -->
<div class="bg-white p-4 flex items-center border-b border-gray-200">
    <a href="/shopsynch/merchant/dashboard" class="text-gray-500 hover:text-gray-700 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-lg font-bold text-gray-800">Create Payment Link</h1>
</div>

<div class="flex-grow p-6 overflow-y-auto" id="form-container">
    <form id="create-link-form" class="space-y-6">
        <!-- Type Selection -->
        <div class="bg-gray-100 p-1 rounded-lg flex text-center text-sm font-medium">
            <div class="w-1/2 bg-white shadow-sm py-2 rounded-md text-indigo-600">Single-Use Invoice</div>
            <div class="w-1/2 py-2 text-gray-500">Reusable Link</div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <input type="number" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border text-lg font-bold">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center border border-gray-300 rounded-lg bg-white w-32">
                <button type="button" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-l-lg">-</button>
                <input type="number" value="1" class="w-full text-center border-none p-2 focus:ring-0">
                <button type="button" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-r-lg">+</button>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 cursor-pointer">
                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="text-sm">Tap to upload</span>
            </div>
        </div>

        <div class="pt-4">
            <button type="button" id="generate-btn" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-colors text-lg">
                Generate Link
            </button>
        </div>
    </form>
</div>

<!-- Success Modal (Hidden by default) -->
<div id="success-modal" class="hidden absolute inset-0 bg-gray-900 bg-opacity-50 z-50 flex flex-col justify-end">
    <div class="bg-white rounded-t-3xl p-6 transform transition-transform translate-y-0 h-3/4 flex flex-col">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

        <div class="text-center flex-grow">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h2>
            <p class="text-gray-500 mb-8">Your payment link is ready to be shared with your customer.</p>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 flex items-center justify-between">
                <span class="text-indigo-600 font-medium truncate mr-4">shopsyn.ch/p/xyz123</span>
                <button class="text-gray-500 hover:text-indigo-600 font-bold" onclick="alert('Link Copied!')">Copy</button>
            </div>

            <button class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-colors text-lg flex items-center justify-center mb-4">
                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Share to WhatsApp
            </button>
            <a href="/shopsynch/merchant/dashboard" class="block w-full py-4 text-gray-500 font-medium">Done</a>
        </div>
    </div>
</div>

<script>
    document.getElementById('generate-btn').addEventListener('click', function() {
        document.getElementById('success-modal').classList.remove('hidden');
    });
</script>
@endsection