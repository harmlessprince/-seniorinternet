@extends('shopsynch.layout')

@section('title', 'Onboarding')

@section('content')
<div class="flex flex-col h-screen" x-data="{
    step: 1,
    bankName: '',
    accountNumber: '',
    accountName: '',
    resolving: false,
    bvn: '',
    resolveAccount() {
        if(this.accountNumber.length === 10 && this.bankName !== '') {
            this.resolving = true;
            // Simulate API call
            setTimeout(() => {
                this.accountName = 'JOHN DOE';
                this.resolving = false;
            }, 1000);
        } else {
            this.accountName = '';
        }
    }
}">
    <!-- Header -->
    <div class="px-6 py-8 bg-blue-600 text-white">
        <h1 class="text-2xl font-bold">Welcome to ShopSynch</h1>
        <p class="text-sm mt-2 opacity-90">Let's set up your payouts</p>
    </div>

    <!-- Content -->
    <div class="flex-1 p-6 overflow-y-auto">
        <!-- Step 1: Bank Details -->
        <div x-show="step === 1" x-transition.opacity>
            <h2 class="text-xl font-bold text-gray-800 mb-4">Where should we send your money?</h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                    <select x-model="bankName" @change="resolveAccount()" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        <option value="">Select a bank</option>
                        <option value="gtb">GTBank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" x-model="accountNumber" @input="resolveAccount()" maxlength="10" placeholder="0123456789" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <!-- Resolution Area -->
                <div class="h-16 flex items-center">
                    <template x-if="resolving">
                        <div class="flex items-center text-blue-600">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Verifying account...
                        </div>
                    </template>
                    <template x-if="accountName && !resolving">
                        <div class="w-full p-3 bg-green-50 border border-green-200 rounded-lg flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="font-medium text-green-800" x-text="accountName"></span>
                        </div>
                    </template>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg text-xs text-gray-500 flex items-start mt-2">
                    <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.</p>
                </div>
            </div>

            <button
                @click="if(accountName) step = 2"
                :disabled="!accountName"
                :class="accountName ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-300 cursor-not-allowed'"
                class="w-full mt-8 text-white font-bold py-4 rounded-xl transition-colors text-lg shadow-md">
                Connect Bank Account
            </button>
        </div>

        <!-- Step 2: Verification -->
        <div x-show="step === 2" x-cloak x-transition.opacity>
            <button @click="step = 1" class="text-blue-600 mb-6 flex items-center text-sm font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back
            </button>

            <h2 class="text-xl font-bold text-gray-800 mb-2">Final Verification</h2>
            <p class="text-gray-600 mb-6 text-sm">To ensure the account belongs to you, please provide your BVN or NIN.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but recommended)</label>
                    <input type="text" x-model="bvn" placeholder="Enter 11 digit number" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <button
                @click="window.location.href = '{{ route('shopsynch.dashboard') }}'"
                class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-colors text-lg shadow-md">
                Complete Setup
            </button>
            <button
                @click="window.location.href = '{{ route('shopsynch.dashboard') }}'"
                class="w-full mt-3 bg-transparent text-gray-500 font-medium py-3 rounded-xl hover:bg-gray-50 transition-colors text-sm">
                Skip for now
            </button>
        </div>
    </div>
</div>
@endsection
