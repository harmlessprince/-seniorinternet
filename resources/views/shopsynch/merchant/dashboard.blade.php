@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Bottom Navigation Mockup -->
<div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around py-3 z-50">
    <a href="/shopsynch/dashboard" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium mt-1">Home</span>
    </a>
    <a href="/shopsynch/orders" class="flex flex-col items-center text-gray-500 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium mt-1">Orders</span>
    </a>
    <a href="/shopsynch/settings" class="flex flex-col items-center text-gray-500 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium mt-1">Settings</span>
    </a>
</div>

<div class="p-6 pb-24">
    <!-- Header Summary -->
    <div class="flex justify-between items-center mb-6 mt-2">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hello, Emeka 👋</h1>
            <p class="text-sm text-gray-500">Ready to make sales today?</p>
        </div>
        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold">
            E
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-5 text-white shadow-lg mb-8">
        <p class="text-blue-100 text-sm font-medium mb-1">Today's Sales</p>
        <h2 class="text-3xl font-bold">₦45,000</h2>
        <div class="mt-4 flex gap-4 text-sm">
            <div><span class="font-bold text-white">3</span> <span class="text-blue-200">Orders</span></div>
            <div><span class="font-bold text-white">1</span> <span class="text-blue-200">Pending</span></div>
        </div>
    </div>

    <!-- The Core Action: Create Link -->
    <button onclick="toggleModal('createLinkModal')" class="w-full bg-white border-2 border-dashed border-blue-400 rounded-xl p-6 flex flex-col items-center justify-center text-blue-600 hover:bg-blue-50 transition-colors shadow-sm mb-8">
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </div>
        <span class="font-bold text-lg">Create Payment Link</span>
        <span class="text-sm text-gray-500 mt-1">Share on WhatsApp & IG</span>
    </button>

    <!-- Recent Orders Summary -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Transactions</h3>
            <a href="/shopsynch/orders" class="text-sm text-blue-600 font-medium">See All</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 divide-y divide-gray-100">
            <!-- Order Item -->
            <div class="p-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">2 mins ago • Sarah J.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦25,000</p>
                    <span class="px-2 py-1 bg-green-50 text-green-700 rounded text-[10px] font-bold uppercase tracking-wider">Paid</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="p-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">G-Shock Watch</p>
                        <p class="text-xs text-gray-500">1 hour ago • Michael O.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦20,000</p>
                    <span class="px-2 py-1 bg-green-50 text-green-700 rounded text-[10px] font-bold uppercase tracking-wider">Paid</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Link Modal (Bottom Drawer Style) -->
<div id="createLinkModal" class="fixed inset-0 bg-black bg-opacity-50 z-[100] hidden flex-col justify-end transition-opacity duration-300">
    <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl shadow-2xl relative transform translate-y-full transition-transform duration-300" id="modalContent">

        <!-- Drag Handle -->
        <div class="w-full flex justify-center pt-3 pb-1" onclick="toggleModal('createLinkModal')">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
        </div>

        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">New Payment Link</h2>
                <button onclick="toggleModal('createLinkModal')" class="p-2 bg-gray-100 rounded-full text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form id="linkForm" onsubmit="event.preventDefault(); generateLink();">
                <!-- Type Selector -->
                <div class="flex bg-gray-100 p-1 rounded-lg mb-5">
                    <button type="button" class="flex-1 py-2 text-sm font-semibold rounded-md bg-white shadow text-gray-800" onclick="switchType(this, 'invoice')">Single Invoice</button>
                    <button type="button" class="flex-1 py-2 text-sm font-semibold rounded-md text-gray-500" onclick="switchType(this, 'reusable')">Reusable Link</button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-gray-500 font-bold">₦</span>
                                <input type="number" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                            </div>
                        </div>
                        <div class="w-24">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                            <input type="number" value="1" min="1" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                        </div>
                    </div>

                    <!-- Image Upload (Mock) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-50">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-sm text-gray-500">Tap to upload from gallery</span>
                        </div>
                    </div>
                </div>

                <button type="submit" id="generateBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl mt-6 transition duration-150 shadow-md">
                    Generate Link
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-[110] hidden flex items-center justify-center p-4 transition-opacity duration-300">
    <div class="bg-white rounded-2xl w-full max-w-sm p-6 text-center transform scale-95 transition-transform duration-300" id="successContent">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h3>
        <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

        <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 mb-6 flex items-center justify-between">
            <span class="text-blue-600 font-medium truncate mr-2" id="generatedLinkText">shopsyn.ch/p/xyz123</span>
            <button onclick="copyLink()" class="p-2 bg-white rounded shadow-sm text-gray-600 hover:text-blue-600 border border-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
            </button>
        </div>

        <div class="space-y-3">
            <a href="https://wa.me/?text=Hi!%20Here%20is%20the%20payment%20link%20for%20your%20order:%20https://shopsyn.ch/p/xyz123" target="_blank" class="w-full bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Share to WhatsApp
            </a>
            <button onclick="closeSuccessModal()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 px-4 rounded-xl transition duration-150">
                Done
            </button>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalID) {
        const modal = document.getElementById(modalID);
        const content = document.getElementById('modalContent');

        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // Slight delay to allow display:block to apply before animating transform
            setTimeout(() => {
                content.classList.remove('translate-y-full');
            }, 10);
        } else {
            content.classList.add('translate-y-full');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }
    }

    function switchType(btn, type) {
        // Reset both buttons
        const buttons = btn.parentElement.children;
        for(let b of buttons) {
            b.classList.remove('bg-white', 'shadow', 'text-gray-800');
            b.classList.add('text-gray-500');
        }
        // Set active
        btn.classList.add('bg-white', 'shadow', 'text-gray-800');
        btn.classList.remove('text-gray-500');
    }

    function generateLink() {
        const btn = document.getElementById('generateBtn');
        const originalText = btn.innerHTML;
        btn.innerHTML = `<svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;
        btn.disabled = true;

        // Mock API call
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            document.getElementById('linkForm').reset();

            // Close create modal
            toggleModal('createLinkModal');

            // Open success modal
            setTimeout(() => {
                const successModal = document.getElementById('successModal');
                const successContent = document.getElementById('successContent');
                successModal.classList.remove('hidden');
                setTimeout(() => {
                    successContent.classList.remove('scale-95');
                    successContent.classList.add('scale-100');
                }, 10);
            }, 300);

        }, 1000);
    }

    function closeSuccessModal() {
        const successModal = document.getElementById('successModal');
        const successContent = document.getElementById('successContent');
        successContent.classList.remove('scale-100');
        successContent.classList.add('scale-95');
        setTimeout(() => {
            successModal.classList.add('hidden');
        }, 300);
    }

    function copyLink() {
        const linkText = document.getElementById('generatedLinkText').innerText;
        navigator.clipboard.writeText(linkText).then(() => {
            alert('Link copied to clipboard!'); // Simple feedback
        });
    }
</script>
@endsection