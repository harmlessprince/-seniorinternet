@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col p-6 h-full" x-data="{
    step: 1,
    bankName: '',
    accountNumber: '',
    resolvedName: '',
    bvn: '',
    verifyAccount() {
        if (this.accountNumber.length === 10 && this.bankName) {
            // Mock API call to resolve account name
            this.resolvedName = 'John Doe Enterprises';
        } else {
            this.resolvedName = '';
        }
    },
    connectBank() {
        if(this.resolvedName) {
            this.step = 2;
        }
    },
    completeOnboarding() {
        window.location.href = '{{ route('shopsynch.merchant.dashboard') }}';
    }
}">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Get Paid Instantly</h1>
        <p class="text-gray-600 mt-2" x-text="step === 1 ? 'Link your bank account to receive money from your sales.' : 'Let\'s quickly verify your identity to keep your account secure.'"></p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-cloak class="flex-1 flex flex-col">
        <div class="space-y-6 flex-1">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <select x-model="bankName" @change="verifyAccount" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border text-lg bg-white">
                    <option value="" disabled selected>Choose your bank</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">Opay</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="verifyAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border text-lg">
            </div>

            <!-- Auto-Resolution -->
            <div x-show="resolvedName" x-transition class="bg-green-50 p-4 rounded-lg border border-green-200 flex items-center space-x-3">
                <div class="bg-green-100 text-green-600 rounded-full p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <p class="text-sm text-green-800 font-medium" x-text="resolvedName"></p>
                    <p class="text-xs text-green-600">Verified Account</p>
                </div>
            </div>

            <p class="text-xs text-gray-500 text-center px-4 pt-4">For compliance and security, your payouts will be matched and sent precisely to the resolved name above.</p>
        </div>

        <div class="mt-6">
            <button @click="connectBank" :disabled="!resolvedName" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-lg">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-cloak class="flex-1 flex flex-col">
        <div class="space-y-6 flex-1">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional)</label>
                <input type="text" x-model="bvn" placeholder="Enter your 11-digit number" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border text-lg">
                <p class="text-xs text-gray-500 mt-2">Providing this helps us raise your transaction limits instantly.</p>
            </div>

            <!-- Trust Marker -->
            <div class="flex items-center justify-center space-x-2 text-gray-500 mt-8">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <span class="text-xs font-medium">Secured with Bank-level Encryption</span>
            </div>
        </div>

        <div class="mt-6 flex flex-col space-y-3">
            <button @click="completeOnboarding" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors text-lg">
                Complete Setup
            </button>
            <button @click="completeOnboarding" class="w-full text-gray-500 font-medium py-3 text-center text-sm hover:text-gray-700">
                Skip for now
            </button>
        </div>
    </div>
</div>
@endsection
