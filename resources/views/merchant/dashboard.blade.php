@extends('layouts.merchant')

@section('content')
<!-- Header -->
<div class="bg-blue-600 text-white px-6 pt-8 pb-16 rounded-b-3xl shadow-md relative">
    <div class="flex justify-between items-center mb-6">
        <div>
            <p class="text-blue-200 text-sm">Hello, Vendor!</p>
            <h1 class="text-2xl font-bold">Adebayo Kicks</h1>
        </div>
        <div class="h-10 w-10 bg-white text-blue-600 rounded-full flex items-center justify-center font-bold shadow">
            AK
        </div>
    </div>

    <div>
        <p class="text-blue-100 text-sm mb-1">Today's Sales</p>
        <h2 class="text-4xl font-extrabold tracking-tight">₦45,500</h2>
    </div>
</div>

<!-- Main Actions Container (Overlapping header) -->
<div class="px-6 -mt-8 relative z-10 mb-6">
    <button onclick="document.getElementById('quick-link-modal').classList.remove('hidden')" class="w-full bg-white rounded-xl shadow-lg p-5 flex items-center justify-center border-2 border-blue-500 transform transition active:scale-95">
        <div class="bg-blue-100 rounded-full p-3 mr-4">
            <i class="fas fa-link text-blue-600 text-xl"></i>
        </div>
        <div class="text-left">
            <h3 class="text-lg font-bold text-gray-900">Create Payment Link</h3>
            <p class="text-xs text-gray-500">Get paid via WhatsApp & Insta</p>
        </div>
        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
    </button>
</div>

<!-- Recent Orders Summary -->
<div class="px-6 mb-20">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-gray-800 text-lg">Recent Money In</h3>
        <a href="/orders" class="text-blue-600 text-sm font-medium hover:underline">See all</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Order Item -->
        <div class="flex items-center p-4 border-b border-gray-50">
            <div class="h-10 w-10 rounded bg-green-100 flex items-center justify-center text-green-600 mr-3">
                <i class="fas fa-check"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-xs text-gray-500">Just now • Chidi</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-green-600">+₦25,000</p>
            </div>
        </div>
        <!-- Order Item -->
        <div class="flex items-center p-4 border-b border-gray-50">
            <div class="h-10 w-10 rounded bg-green-100 flex items-center justify-center text-green-600 mr-3">
                <i class="fas fa-check"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm font-bold text-gray-900">Nike Dunk Low</p>
                <p class="text-xs text-gray-500">2 hrs ago • Sarah</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-green-600">+₦20,500</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Link Modal (Hidden by default) -->
<div id="quick-link-modal" class="hidden fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background overlay -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity max-w-md mx-auto" aria-hidden="true" onclick="document.getElementById('quick-link-modal').classList.add('hidden')"></div>

    <div class="flex items-end sm:items-center justify-center min-h-full p-0 sm:p-4 text-center max-w-md mx-auto">
        <!-- Modal panel -->
        <div class="relative bg-white rounded-t-2xl sm:rounded-2xl text-left overflow-hidden shadow-xl transform transition-all w-full mt-24">

            <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">New Payment Link</h3>
                <button onclick="document.getElementById('quick-link-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="bg-white px-4 pt-5 pb-6 sm:p-6 sm:pb-4" id="form-view">
                <div class="space-y-4">
                    <!-- Toggle -->
                    <div class="flex bg-gray-100 p-1 rounded-lg">
                        <button class="flex-1 bg-white shadow-sm py-2 rounded-md text-sm font-medium text-gray-900">Single Invoice</button>
                        <button class="flex-1 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700">Reusable Link</button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" placeholder="e.g. AirForce 1 - Size 42" class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div class="flex space-x-3">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm font-medium">₦</span>
                                </div>
                                <input type="number" placeholder="0.00" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-8 pr-3 py-3 sm:text-sm border-gray-300 rounded-lg">
                            </div>
                        </div>
                        <div class="w-24">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                            <input type="number" value="1" min="1" class="focus:ring-blue-500 focus:border-blue-500 block w-full px-3 py-3 sm:text-sm border-gray-300 rounded-lg">
                        </div>
                    </div>

                    <!-- Optional Image Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Photo <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-image mx-auto text-3xl text-gray-400"></i>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <span class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Upload a file</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="button" onclick="showSuccessView()" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-4 bg-blue-600 text-lg font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Generate Link
                    </button>
                </div>
            </div>

            <!-- Success View (Hidden initially) -->
            <div class="bg-white px-4 pt-8 pb-8 hidden text-center" id="success-view">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-2xl text-green-600"></i>
                </div>
                <h3 class="text-xl leading-6 font-bold text-gray-900 mb-2">Link Generated!</h3>
                <p class="text-sm text-gray-500 mb-6">Ready to share with your customer.</p>

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between mb-6">
                    <span class="text-sm text-gray-800 font-medium truncate mr-2" id="generated-link">shopsyn.ch/p/xyz123</span>
                    <button onclick="copyLink()" class="text-blue-600 font-bold text-sm bg-blue-50 px-3 py-1.5 rounded" id="copy-btn">
                        COPY
                    </button>
                </div>

                <div class="space-y-3">
                    <button class="w-full flex items-center justify-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-green-500 hover:bg-green-600">
                        <i class="fab fa-whatsapp mr-2 text-xl"></i> Share to WhatsApp
                    </button>
                    <button onclick="resetModal()" class="w-full flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Create Another
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function showSuccessView() {
        document.getElementById('form-view').classList.add('hidden');
        document.getElementById('success-view').classList.remove('hidden');
    }

    function resetModal() {
        document.getElementById('success-view').classList.add('hidden');
        document.getElementById('form-view').classList.remove('hidden');
        // Close modal
        document.getElementById('quick-link-modal').classList.add('hidden');
    }

    function copyLink() {
        const btn = document.getElementById('copy-btn');
        btn.innerHTML = '<i class="fas fa-check"></i>';
        btn.classList.replace('text-blue-600', 'text-green-600');
        btn.classList.replace('bg-blue-50', 'bg-green-50');
        setTimeout(() => {
            btn.innerHTML = 'COPY';
            btn.classList.replace('text-green-600', 'text-blue-600');
            btn.classList.replace('bg-green-50', 'bg-blue-50');
        }, 2000);
    }
</script>
@endsection