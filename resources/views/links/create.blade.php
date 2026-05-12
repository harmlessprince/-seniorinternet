@extends('layouts.app')

@section('header')
    <div class="flex items-center">
        <a href="/" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </div>
@endsection

@section('content')
<div class="p-6">
    <form id="createLinkForm" class="space-y-6" onsubmit="event.preventDefault(); showSuccessModal();">
        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex text-sm font-medium">
            <button type="button" class="flex-1 bg-white shadow-sm rounded-md py-2 text-gray-900 transition-all">Single Invoice</button>
            <button type="button" class="flex-1 py-2 text-gray-500 hover:text-gray-900 transition-all">Reusable Link</button>
        </div>

        <!-- Item Name -->
        <div>
            <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">What are you selling?</label>
            <input type="text" id="item_name" name="item_name" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900" required>
        </div>

        <!-- Price -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">₦</span>
                </div>
                <input type="number" id="price" name="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 pl-8 pr-4 border text-gray-900" required>
            </div>
        </div>

        <!-- Quantity -->
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity Available</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900" required>
        </div>

        <!-- Image Upload (Mock) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Photo <span class="text-gray-400 font-normal">(Optional)</span></label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <span class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                            Upload a file
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4 pb-8">
            <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Generate Link
            </button>
        </div>
    </form>
</div>

<!-- Success Modal / Drawer -->
<div id="successModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-50 hidden flex items-end sm:items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-t-2xl sm:rounded-2xl p-6 transform transition-transform translate-y-full" id="modalContent">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 sm:hidden"></div>

        <div class="text-center mb-6">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Link Created!</h3>
            <p class="text-sm text-gray-500 mt-2">Your payment link is ready to be shared with your customer.</p>
        </div>

        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6 flex items-center justify-between">
            <span class="text-gray-800 font-mono text-sm truncate mr-2" id="generatedLink">shopsyn.ch/p/af1-sz42</span>
            <button onclick="copyLink()" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center px-2 py-1 rounded hover:bg-blue-50 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                Copy
            </button>
        </div>

        <div class="space-y-3">
            <button class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-500 hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Share on WhatsApp
            </button>
            <button onclick="closeSuccessModal()" class="w-full py-3.5 px-4 text-sm font-medium text-gray-700 hover:text-gray-900 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 transition-colors">
                Done
            </button>
        </div>
    </div>
</div>

<script>
    function showSuccessModal() {
        const modal = document.getElementById('successModal');
        const content = document.getElementById('modalContent');

        // Generate mock link based on input
        const itemName = document.getElementById('item_name').value;
        if(itemName) {
            const slug = itemName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            document.getElementById('generatedLink').innerText = `shopsyn.ch/p/${slug.substring(0,10)}`;
        }

        modal.classList.remove('hidden');
        // Small delay to allow display:block to apply before animating transform
        setTimeout(() => {
            content.classList.remove('translate-y-full');
        }, 10);
    }

    function closeSuccessModal() {
        const modal = document.getElementById('successModal');
        const content = document.getElementById('modalContent');

        content.classList.add('translate-y-full');
        setTimeout(() => {
            modal.classList.add('hidden');
            window.location.href = '/'; // redirect to dashboard
        }, 300);
    }

    function copyLink() {
        const linkText = document.getElementById('generatedLink').innerText;
        navigator.clipboard.writeText(linkText).then(() => {
            alert('Link copied to clipboard!');
        });
    }
</script>
@endsection
