@extends('shopsynch.layouts.app')

@section('title', 'Onboarding - ShopSynch')

@section('content')
<div x-data="{
    step: 1,
    accountNumber: '',
    resolvedName: '',
    isLoading: false,
    bvn: '',

    resolveAccount() {
        if(this.accountNumber.length === 10) {
            this.isLoading = true;
            // Mock API call to resolve account
            setTimeout(() => {
                this.resolvedName = 'CHUKWUEMEKA JOHN DOE';
                this.isLoading = false;
            }, 800);
        } else {
            this.resolvedName = '';
        }
    },

    nextStep() {
        if(this.resolvedName) {
            this.step = 2;
        }
    },

    completeOnboarding() {
        window.location.href = '/shopsynch/dashboard';
    }
}" class="flex flex-col h-full justify-center">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Step <span x-text="step"></span> of 2</span>
            <span class="text-xs font-semibold text-shopsynch uppercase" x-show="step === 1">Bank Details</span>
            <span class="text-xs font-semibold text-shopsynch uppercase" x-show="step === 2">Verification</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-1.5">
            <div class="bg-shopsynch h-1.5 rounded-full transition-all duration-300" :class="step === 1 ? 'w-1/2' : 'w-full'"></div>
        </div>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity class="bg-white p-6 rounded-2xl shadow-soft border border-gray-100">
        <div class="mb-6 text-center">
            <div class="w-12 h-12 bg-shopsynch-light text-shopsynch rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Where should we send your money?</h2>
            <p class="text-sm text-gray-500">Connect your bank account to receive payouts instantly when customers pay.</p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border">
                    <option value="">Select your bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border text-lg tracking-widest text-center">
            </div>

            <!-- Auto-Resolution Area -->
            <div class="h-16 flex items-center justify-center">
                <div x-show="isLoading" class="text-gray-400 flex items-center text-sm">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-shopsynch" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Verifying account...
                </div>
                <div x-show="resolvedName && !isLoading" class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded-lg text-sm font-medium w-full text-center flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span x-text="resolvedName"></span>
                </div>
            </div>

            <div class="bg-blue-50 p-3 rounded-lg flex items-start space-x-3 text-xs text-blue-800">
                <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p>For compliance and security, your payouts will be matched and sent precisely to <span class="font-bold" x-text="resolvedName || 'the resolved account name'"></span>.</p>
            </div>

            <button @click="nextStep" :disabled="!resolvedName" :class="resolvedName ? 'bg-shopsynch hover:bg-shopsynch-dark text-white shadow-lg shadow-shopsynch/30' : 'bg-gray-200 text-gray-400 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-all duration-200 mt-4">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" style="display: none;" x-transition.opacity class="bg-white p-6 rounded-2xl shadow-soft border border-gray-100">
        <div class="mb-6 text-center">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Verify your identity</h2>
            <p class="text-sm text-gray-500">To keep the platform safe, we need to verify that you own this account.</p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" x-model="bvn" placeholder="Enter your 11-digit BVN" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border text-lg text-center tracking-widest">
            </div>

            <div class="text-xs text-center text-gray-500 mt-2">
                Your data is encrypted and securely processed. We do not store your BVN.
            </div>

            <div class="pt-4 flex flex-col space-y-3">
                <button @click="completeOnboarding" class="w-full bg-shopsynch hover:bg-shopsynch-dark text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-shopsynch/30 transition-colors">
                    Verify & Finish
                </button>
                <button @click="step = 1" class="w-full py-3 text-gray-500 font-medium hover:text-gray-700 transition-colors">
                    Back to Bank Details
                </button>
            </div>
        </div>
    </div>
</div>
@endsection