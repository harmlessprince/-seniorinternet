@extends('layouts.app')

@section('title', 'Create Link - ShopSynch')

@section('content')
<!-- Header -->
<div class="bg-white px-4 py-4 border-b border-gray-200 sticky top-0 z-10 flex items-center">
    <a href="{{ route('merchant.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
</div>

<div class="px-6 py-6">
    <form id="create-link-form" class="space-y-6">
        <!-- Link Type Selector -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
            <div class="flex rounded-lg shadow-sm">
                <button type="button" class="flex-1 px-4 py-3 bg-blue-50 border border-blue-600 text-blue-700 font-medium rounded-l-lg focus:outline-none">Single-Use Invoice</button>
                <button type="button" class="flex-1 px-4 py-3 bg-white border border-gray-300 text-gray-700 font-medium rounded-r-lg focus:outline-none hover:bg-gray-50">Reusable Product Link</button>
            </div>
        </div>

        <!-- Item Name Input -->
        <div>
            <label for="item_name" class="block text-sm font-medium text-gray-700 mb-2">Item Name</label>
            <input type="text" id="item_name" name="item_name" placeholder="e.g. AirForce 1 - Size 42" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
        </div>

        <!-- Price Input -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price (₦)</label>
            <div class="relative rounded-lg shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm text-lg font-bold">₦</span>
                </div>
                <input type="number" id="price" name="price" placeholder="0.00" class="block w-full pl-8 text-lg border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
            </div>
        </div>

        <!-- Quantity Selector -->
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity (Optional Max)</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
        </div>

        <!-- Add Image -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Product Image (Optional)</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                            <span>Upload a file</span>
                            <input id="file-upload" name="file-upload" type="file" class="sr-only">
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-4 pb-20">
            <button type="button" onclick="showSuccessModal()" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Generate Link
            </button>
        </div>
    </form>
</div>

<!-- Success Modal / Drawer -->
<div id="success-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="hideSuccessModal()"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-t-2xl px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full sm:p-6 w-full absolute bottom-0 max-w-[430px] left-1/2 -translate-x-1/2">
            <div>
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div class="mt-3 text-center sm:mt-5">
                    <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">
                        Link Generated!
                    </h3>
                    <div class="mt-4 bg-gray-100 rounded-lg p-4 flex justify-between items-center border border-gray-200">
                        <span class="text-gray-700 font-mono text-sm truncate mr-2">shopsyn.ch/p/xyz123</span>
                        <button class="text-blue-600 font-medium text-sm flex-shrink-0" onclick="copyToClipboard(this)">Copy</button>
                    </div>
                </div>
            </div>
            <div class="mt-6">
                <button type="button" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-3 bg-[#25D366] text-base font-medium text-white hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:text-sm items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    Share directly to WhatsApp
                </button>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:text-sm" onclick="hideSuccessModal()">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function showSuccessModal() {
        document.getElementById('success-modal').classList.remove('hidden');
    }

    function hideSuccessModal() {
        document.getElementById('success-modal').classList.add('hidden');
    }

    function copyToClipboard(button) {
        button.innerText = 'Copied!';
        button.classList.add('text-green-600');
        button.classList.remove('text-blue-600');
        setTimeout(() => {
            button.innerText = 'Copy';
            button.classList.remove('text-green-600');
            button.classList.add('text-blue-600');
        }, 2000);
    }
</script>
@endsection
