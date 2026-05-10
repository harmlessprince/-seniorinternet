@extends('layouts.shopsynch')

@section('content')
<!-- Checkout Header -->
<div class="bg-gray-900 text-white p-6 pt-8 rounded-b-3xl shadow-lg relative">
    <div class="flex items-center justify-center mb-4">
        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-900 font-bold text-xl mr-3 shadow-md">
            S
        </div>
        <div>
            <h1 class="font-bold text-lg leading-tight">ShoeHub NG</h1>
            <p class="text-xs text-gray-300 flex items-center"><i class="fa-solid fa-circle-check text-green-400 mr-1 text-[10px]"></i> Verified Merchant</p>
        </div>
    </div>

    <!-- Product Info -->
    <div class="bg-white/10 p-4 rounded-xl backdrop-blur-sm border border-white/20 mt-2">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="font-bold text-lg">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-300 mt-1">Qty: 1</p>
            </div>
            <p class="font-bold text-lg">₦25,000</p>
        </div>
    </div>
</div>

<div class="p-4 pb-32">
    <form action="{{ route('checkout.success', ['link_id' => $link_id ?? 'xyz123']) }}" method="GET" class="space-y-6">

        <!-- Customer Info -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center">
                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2 text-xs">1</div>
                Your Information
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" required placeholder="e.g. Chinedu Okafor" class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" required placeholder="0801 234 5678" class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" placeholder="chinedu@example.com" class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Delivery Info -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center">
                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2 text-xs">2</div>
                Delivery Details
            </h3>
            <div class="space-y-4">
                <div class="flex space-x-3">
                    <div class="w-1/2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">State</label>
                        <select required class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm bg-white">
                            <option value="lagos" selected>Lagos</option>
                            <option value="abuja">Abuja</option>
                            <option value="rivers">Rivers</option>
                        </select>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">LGA</label>
                        <select required class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm bg-white" onchange="updateDeliveryFee(this.value)">
                            <option value="" disabled selected>Select LGA</option>
                            <option value="ikeja">Ikeja</option>
                            <option value="lekki">Lekki</option>
                            <option value="surulere">Surulere</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Detailed Address</label>
                    <textarea required rows="2" placeholder="Street name, house number, landmarks..." class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"></textarea>
                </div>
            </div>
        </div>

        <!-- Summary & Payment (Sticky Bottom) -->
        <div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-20 pb-safe" style="padding-bottom: env(safe-area-inset-bottom, 16px);">
            <div class="p-4 space-y-2 text-sm border-b border-gray-100">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal</span>
                    <span>₦25,000</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Delivery Fee</span>
                    <span id="delivery-fee">Select LGA</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 text-lg pt-1">
                    <span>Total to Pay</span>
                    <span id="total-price">₦25,000</span>
                </div>
            </div>

            <div class="p-4 pt-2">
                <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Pay Now
                </button>
                <div class="mt-3 flex justify-center items-center text-[10px] text-gray-400 space-x-2">
                    <i class="fa-solid fa-lock text-gray-300"></i>
                    <span>Secured by Paystack & ShopSynch</span>
                </div>
            </div>
        </div>

    </form>
</div>

<script>
    function updateDeliveryFee(lga) {
        const feeElement = document.getElementById('delivery-fee');
        const totalElement = document.getElementById('total-price');

        let fee = 0;
        if(lga === 'ikeja' || lga === 'surulere') {
            fee = 2500;
        } else if(lga === 'lekki') {
            fee = 4000;
        }

        if(fee > 0) {
            feeElement.innerText = '₦' + fee.toLocaleString();
            totalElement.innerText = '₦' + (25000 + fee).toLocaleString();
        } else {
            feeElement.innerText = 'Select LGA';
            totalElement.innerText = '₦25,000';
        }
    }
</script>
@endsection
