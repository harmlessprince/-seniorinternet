@extends('shopsynch.layout')

@section('content')
<div class="p-6 h-full flex flex-col" x-data="{
    accountNumber: '',
    resolvedName: '',
    bankName: '',
    resolveAccount() {
        if (this.accountNumber.length === 10) {
            // Simulated API call for Bank Resolution
            this.resolvedName = 'John Doe Enterprises';
        } else {
            this.resolvedName = '';
        }
    }
}">
    <!-- Header -->
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-sm">Let's get your payout account set up before you start selling.</p>
    </div>

    <!-- Onboarding Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex-1">
        <h2 class="text-xl font-semibold mb-6">Bank Details</h2>

        <form action="#" @submit.prevent="window.location.href='/shopsynch/merchant/dashboard'" class="space-y-5">

            <!-- Bank Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <select x-model="bankName" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all" required>
                    <option value="" disabled selected>Choose your bank</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">Opay</option>
                </select>
            </div>

            <!-- Account Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input
                    type="text"
                    x-model="accountNumber"
                    @input="resolveAccount()"
                    maxlength="10"
                    placeholder="e.g. 0123456789"
                    class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                    required
                >

                <!-- Auto-Resolution Label -->
                <div x-show="resolvedName" x-transition class="mt-2 text-sm text-green-600 flex items-center font-medium bg-green-50 p-2 rounded-md">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span x-text="resolvedName"></span>
                </div>
            </div>

            <!-- KYC / Verification (Optional) -->
            <div class="pt-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but Recommended)</label>
                <input
                    type="text"
                    placeholder="For faster verification"
                    class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                >
                <p class="text-xs text-gray-400 mt-1">We use this to verify your identity securely.</p>
            </div>

            <!-- KYC Disclaimer -->
            <div class="bg-blue-50 p-3 rounded-lg border border-blue-100 mt-6">
                <p class="text-xs text-blue-800 flex items-start">
                    <svg class="w-4 h-4 mr-1.5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>For compliance and security, your payouts will be matched and sent precisely to <strong x-text="resolvedName ? resolvedName : 'the account name'"></strong>.</span>
                </p>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button
                    type="submit"
                    class="w-full bg-black text-white font-semibold text-lg py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    x-bind:disabled="!bankName || accountNumber.length !== 10"
                >
                    Connect Bank Account
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
