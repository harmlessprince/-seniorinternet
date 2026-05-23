@extends('shopsynch.layout')

@section('title', 'Create Quick Link')

@section('header')
    <a href="{{ url('/shopsynch/dashboard') }}" class="text-gray-500 hover:text-gray-900 flex items-center">
        <ion-icon name="arrow-back-outline" class="text-xl"></ion-icon>
    </a>
    <h1 class="text-xl font-bold text-gray-900 absolute left-1/2 transform -translate-x-1/2">Create Link</h1>
    <div class="w-6"></div> <!-- Spacer for centering -->
@endsection

@section('content')
<form id="createLinkForm" class="space-y-5">
    <!-- Link Type -->
    <div class="bg-gray-50 p-1 rounded-lg flex border border-gray-200">
        <button type="button" class="w-1/2 py-2 text-sm font-medium bg-white shadow rounded text-gray-900">Single Use</button>
        <button type="button" class="w-1/2 py-2 text-sm font-medium text-gray-500">Reusable</button>
    </div>

    <!-- Product Image (Optional) -->
    <div>
        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50 hover:bg-gray-100 cursor-pointer">
            <div class="space-y-1 text-center">
                <ion-icon name="image-outline" class="mx-auto h-10 w-10 text-gray-400"></ion-icon>
                <div class="flex text-sm text-gray-600 justify-center">
                    <span class="relative cursor-pointer bg-transparent rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                        Upload a photo
                    </span>
                </div>
                <p class="text-xs text-gray-500">PNG, JPG up to 5MB (Optional)</p>
            </div>
        </div>
    </div>

    <!-- Item Name -->
    <div>
        <label for="item_name" class="block text-sm font-bold text-gray-700 mb-1">Item Name</label>
        <input type="text" id="item_name" name="item_name" placeholder="e.g., AirForce 1 - Size 42" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md py-3 px-3 border" required>
    </div>

    <div class="flex space-x-4">
        <!-- Price -->
        <div class="w-2/3">
            <label for="price" class="block text-sm font-bold text-gray-700 mb-1">Price (₦)</label>
            <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">₦</span>
                </div>
                <input type="number" id="price" name="price" class="block w-full pl-8 pr-12 sm:text-lg border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 py-3 border" placeholder="0.00" required>
            </div>
        </div>

        <!-- Quantity -->
        <div class="w-1/3">
            <label for="quantity" class="block text-sm font-bold text-gray-700 mb-1">Qty</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md py-3 px-3 border text-center">
        </div>
    </div>

    <!-- Generate Button -->
    <div class="pt-6">
        <button type="button" onclick="showSuccessModal()" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Generate Link
        </button>
    </div>
</form>

<!-- Success Modal Overlay -->
<div id="successModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl overflow-hidden shadow-xl transform transition-all max-w-sm w-full p-6 text-center relative">
        <button onclick="hideSuccessModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <ion-icon name="close-outline" class="text-2xl"></ion-icon>
        </button>

        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
            <ion-icon name="checkmark-outline" class="h-8 w-8 text-green-600"></ion-icon>
        </div>

        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-2">Link Generated!</h3>
        <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

        <div class="bg-gray-50 rounded border border-gray-200 p-3 mb-6 flex items-center justify-between">
            <span class="text-blue-600 font-mono text-sm truncate pr-2" id="generatedLink">shopsyn.ch/p/xyz123</span>
            <button onclick="copyLink()" class="text-gray-500 hover:text-blue-600 p-1 flex-shrink-0" id="copyBtn">
                <ion-icon name="copy-outline" class="text-lg"></ion-icon>
            </button>
        </div>

        <button onclick="shareWhatsApp()" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-[#25D366] hover:bg-[#128C7E] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#25D366]">
            <ion-icon name="logo-whatsapp" class="mr-2 text-xl"></ion-icon>
            Share to WhatsApp
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function showSuccessModal() {
        // Basic validation mock
        const name = document.getElementById('item_name').value;
        const price = document.getElementById('price').value;
        if(!name || !price) {
            alert('Please fill in Item Name and Price');
            return;
        }

        document.getElementById('successModal').classList.remove('hidden');
    }

    function hideSuccessModal() {
        document.getElementById('successModal').classList.add('hidden');
    }

    function copyLink() {
        // In a real app, use navigator.clipboard
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<ion-icon name="checkmark-outline" class="text-green-500 text-lg"></ion-icon>';
        setTimeout(() => {
            btn.innerHTML = '<ion-icon name="copy-outline" class="text-lg"></ion-icon>';
        }, 2000);
    }

    function shareWhatsApp() {
        alert('Simulating deep link to WhatsApp with prefilled message...');
        window.location.href = "{{ url('/shopsynch/dashboard') }}";
    }
</script>
@endpush