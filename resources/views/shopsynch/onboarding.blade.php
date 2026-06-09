@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboardingForm()" class="flex-1 flex flex-col p-6 bg-white">
    <!-- Header -->
    <div class="mb-8 pt-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-600">Let's set up where you want to receive your money. It only takes a minute.</p>
    </div>

    <!-- Form Area -->
    <div class="flex-1">
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
            <div class="relative">
                <select x-model="bank" class="block w-full appearance-none bg-white border border-gray-300 px-4 py-3 pr-8 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg">
                    <option value="" disabled selected>Choose your bank</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">Guaranty Trust Bank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">OPay</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
            <input
                x-model="accountNumber"
                @input="resolveAccount"
                type="text"
                maxlength="10"
                inputmode="numeric"
                class="block w-full border border-gray-300 rounded-xl px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg"
                placeholder="0123456789">
        </div>

        <!-- Auto Resolution Label -->
        <div x-show="resolvedName" class="mb-6 p-4 bg-green-50 rounded-xl border border-green-200 transition-all duration-300" x-transition>
            <div class="flex items-center gap-3">
                <div class="bg-green-100 p-2 rounded-full text-green-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <p class="text-xs text-green-800 font-medium uppercase tracking-wide">Account Verified</p>
                    <p class="text-lg font-bold text-gray-900" x-text="resolvedName"></p>
                </div>
            </div>
        </div>

        <!-- KYC / BVN Section (Optional) -->
        <div x-show="resolvedName" x-transition class="mb-6">
             <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN (Recommended)</label>
             <input type="text" placeholder="11-digit BVN" class="block w-full border border-gray-300 rounded-xl px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 text-lg">
             <p class="text-xs text-gray-500 mt-2">For compliance and security, payouts will be sent to <span class="font-bold" x-text="resolvedName"></span>.</p>
        </div>
    </div>

    <!-- Action Button -->
    <div class="mt-auto pt-6 border-t border-gray-100">
        <button
            @click="window.location.href = '{{ route('shopsynch.dashboard') }}'"
            :disabled="!resolvedName"
            :class="!resolvedName ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-gray-900 text-white shadow-lg hover:bg-gray-800 hover:-translate-y-1 transform transition-all duration-200'"
            class="w-full py-4 rounded-xl font-bold text-lg">
            Connect Bank Account
        </button>
    </div>
</div>

<script>
    function onboardingForm() {
        return {
            bank: '',
            accountNumber: '',
            resolvedName: '',

            resolveAccount() {
                // Mock API call to Paystack Bank Resolution API
                if (this.accountNumber.length === 10 && this.bank) {
                    // Simulate network delay
                    setTimeout(() => {
                        this.resolvedName = 'CHUKWUDI JOHN DOE';
                    }, 500);
                } else {
                    this.resolvedName = '';
                }
            }
        }
    }
</script>
@endsection
