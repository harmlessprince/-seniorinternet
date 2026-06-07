@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div class="flex-1 flex flex-col justify-center px-6 py-8" x-data="{ step: 1, accountNumber: '', resolvedName: '', bvn: '' }">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-sm">Let's get your account ready to receive payments instantly.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity>
        <h2 class="text-xl font-semibold mb-6">1. Where should we send your money?</h2>

        <form @submit.prevent="step = 2" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3 px-4 bg-gray-50 border appearance-none">
                    <option value="">Select a Bank...</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" maxlength="10" required placeholder="0123456789"
                    @input="if(accountNumber.length === 10) resolvedName = 'CHUKWUEMEKA JOHN DOE'"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3 px-4 bg-gray-50 border">
            </div>

            <div x-show="resolvedName" x-transition class="bg-green-50 p-4 rounded-lg border border-green-200">
                <p class="text-xs text-green-800 font-medium uppercase tracking-wide mb-1">Resolved Account Name</p>
                <p class="text-lg font-bold text-green-900" x-text="resolvedName"></p>
                <p class="text-xs text-green-700 mt-2">For compliance and security, your payouts will be matched and sent precisely to this account.</p>
            </div>

            <button type="submit" class="w-full bg-shopsynch-600 text-white font-bold py-4 px-4 rounded-xl shadow-md hover:bg-shopsynch-700 transition active:scale-95 text-lg mt-6">
                Connect Bank Account
            </button>
        </form>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity style="display: none;">
        <button @click="step = 1" class="text-shopsynch-600 font-medium text-sm mb-4 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </button>

        <h2 class="text-xl font-semibold mb-2">2. Verify Identity</h2>
        <p class="text-gray-500 text-sm mb-6">Quick verification to ensure you are the account holder.</p>

        <form @submit.prevent="window.location.href='/shopsynch/dashboard'" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but Recommended)</label>
                <input type="text" x-model="bvn" placeholder="Enter 11 digits"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3 px-4 bg-gray-50 border">
            </div>

            <div class="flex flex-col space-y-3 mt-8">
                <button type="submit" class="w-full bg-shopsynch-600 text-white font-bold py-4 px-4 rounded-xl shadow-md hover:bg-shopsynch-700 transition active:scale-95 text-lg">
                    Complete Setup
                </button>
                <button type="button" @click="window.location.href='/shopsynch/dashboard'" class="w-full text-gray-500 font-medium py-3 px-4 hover:text-gray-800 transition">
                    Skip for now
                </button>
            </div>
        </form>
    </div>
</div>
@endsection