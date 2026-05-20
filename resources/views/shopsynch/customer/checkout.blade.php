@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="relative min-h-screen bg-gray-50 flex flex-col">
    <!-- Trust Header -->
    <div class="bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-50 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xs">EJ</div>
            <span class="font-bold text-gray-800 text-sm">Emeka's Kicks</span>
        </div>
        <div class="flex items-center text-green-600 text-xs font-semibold bg-green-50 px-2 py-1 rounded">
            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            Secured
        </div>
    </div>

    <!-- Main Form Scroll Area -->
    <div class="flex-1 overflow-y-auto p-4 pb-32" id="checkoutFormArea">

        <!-- Product Summary Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
            <div class="flex gap-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex flex-col justify-center">
                    <h2 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                    <p class="font-bold text-blue-600">₦25,000</p>
                </div>
            </div>
        </div>

        <form id="checkoutForm" onsubmit="event.preventDefault(); initiatePayment();">
            <!-- Customer Info -->
            <h3 class="font-bold text-gray-800 mb-3 px-1 text-sm uppercase tracking-wider">Your Details</h3>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" placeholder="John Doe" class="w-full border border-gray-300 rounded-lg p-3 text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg p-3 text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional for receipt)</span></label>
                    <input type="email" placeholder="john@example.com" class="w-full border border-gray-300 rounded-lg p-3 text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                </div>
            </div>

            <!-- Delivery Info -->
            <h3 class="font-bold text-gray-800 mb-3 px-1 text-sm uppercase tracking-wider">Delivery Address</h3>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6 space-y-4">
                <div class="flex gap-3">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select id="stateSelect" class="w-full border border-gray-300 rounded-lg p-3 text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white text-base">
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja (FCT)</option>
                            <option value="rivers">Rivers</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                        <select id="lgaSelect" class="w-full border border-gray-300 rounded-lg p-3 text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white text-base" onchange="calculateDelivery()">
                            <option value="" disabled selected>Select Area</option>
                            <option value="ikeja">Ikeja (Mainland)</option>
                            <option value="lekki">Lekki (Island)</option>
                            <option value="other">Other Area</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                    <textarea placeholder="e.g. 14 Admiralty Way, Block B" rows="2" class="w-full border border-gray-300 rounded-lg p-3 text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none text-base resize-none" required></textarea>
                </div>
            </div>
        </form>
    </div>

    <!-- Sticky Bottom Payment Bar -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 rounded-t-2xl shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-50 transition-transform duration-300" id="paymentBar">

        <!-- Cost Breakdown -->
        <div class="mb-3 space-y-1">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Subtotal</span>
                <span class="font-medium text-gray-800">₦25,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500">
                <span>Delivery Fee</span>
                <span id="deliveryFeeDisplay" class="font-medium text-gray-800">Select Area</span>
            </div>
            <div class="flex justify-between items-end pt-2 border-t border-gray-100 mt-2">
                <span class="font-bold text-gray-800">Total to Pay</span>
                <span id="totalDisplay" class="font-black text-2xl text-gray-900">₦25,000</span>
            </div>
        </div>

        <button onclick="initiatePayment()" id="payBtn" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-xl transition duration-150 shadow-lg flex justify-center items-center gap-2 text-lg disabled:opacity-50 disabled:cursor-not-allowed">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Pay Now
        </button>
        <div class="text-center mt-2 flex justify-center items-center gap-1 opacity-70">
            <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-widest">Secured by</span>
            <img src="https://upload.wikimedia.org/wikipedia/commons/0/0b/Paystack_Logo.png" alt="Paystack" class="h-3 grayscale opacity-70">
        </div>
    </div>
</div>

<!-- Success Overlay -->
<div id="successOverlay" class="fixed inset-0 bg-white z-[100] hidden flex-col items-center justify-center p-6 text-center">
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 animate-bounce">
        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
    </div>
    <h1 class="text-3xl font-black text-gray-900 mb-3">Payment Successful!</h1>
    <p class="text-gray-500 mb-8 max-w-xs">Emeka's Kicks has received your order and delivery details. Your receipt has been sent to WhatsApp.</p>

    <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 w-full max-w-xs mb-8 text-left">
        <p class="text-xs text-gray-400 mb-1">Amount Paid</p>
        <p class="text-xl font-bold text-gray-900 mb-3">₦27,500</p>
        <p class="text-xs text-gray-400 mb-1">Order Reference</p>
        <p class="font-mono font-bold text-gray-700">SHP-902-XYZ</p>
    </div>

    <a href="https://wa.me/?text=Hi!%20I%20just%20paid%20for%20an%20order." target="_blank" class="w-full max-w-xs bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold py-4 px-4 rounded-xl flex items-center justify-center gap-2 shadow-md">
        Return to WhatsApp Chat
    </a>
</div>

<script>
    const ITEM_PRICE = 25000;
    let currentDeliveryFee = 0;

    function calculateDelivery() {
        const lga = document.getElementById('lgaSelect').value;
        const feeDisplay = document.getElementById('deliveryFeeDisplay');
        const totalDisplay = document.getElementById('totalDisplay');

        if (lga === 'ikeja') {
            currentDeliveryFee = 2500;
        } else if (lga === 'lekki') {
            currentDeliveryFee = 4000;
        } else if (lga === 'other') {
            currentDeliveryFee = 6000;
        } else {
            currentDeliveryFee = 0;
        }

        if (currentDeliveryFee > 0) {
            feeDisplay.innerText = '₦' + currentDeliveryFee.toLocaleString();
            feeDisplay.classList.add('text-gray-800');
            feeDisplay.classList.remove('text-red-500');
        } else {
            feeDisplay.innerText = 'Select Area';
        }

        const total = ITEM_PRICE + currentDeliveryFee;
        totalDisplay.innerText = '₦' + total.toLocaleString();
    }

    function initiatePayment() {
        // Validate form
        const form = document.getElementById('checkoutForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (currentDeliveryFee === 0) {
            const feeDisplay = document.getElementById('deliveryFeeDisplay');
            feeDisplay.innerText = 'Required';
            feeDisplay.classList.add('text-red-500');
            document.getElementById('lgaSelect').focus();
            return;
        }

        const btn = document.getElementById('payBtn');
        const originalContent = btn.innerHTML;
        btn.innerHTML = `<svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;
        btn.disabled = true;

        // Mock payment gateway delay
        setTimeout(() => {
            // Show Success Overlay
            document.getElementById('checkoutFormArea').classList.add('hidden');
            document.getElementById('paymentBar').classList.add('hidden');
            document.getElementById('successOverlay').classList.remove('hidden');
            document.getElementById('successOverlay').classList.add('flex');
        }, 1500);
    }
</script>
@endsection