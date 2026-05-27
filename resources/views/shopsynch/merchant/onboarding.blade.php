@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col p-6" x-data="{
    step: 1,
    bankName: '',
    accountNumber: '',
    accountName: '',
    bvn: '',
    isResolving: false,

    checkAccountNumber() {
        if (this.accountNumber.length === 10) {
            this.isResolving = true;
            // Simulate API call to Paystack
            setTimeout(() => {
                this.accountName = 'JOHN DOE';
                this.isResolving = false;
            }, 1000);
        } else {
            this.accountName = '';
        }
    },

    nextStep() {
        if (this.accountNumber.length === 10 && this.accountName) {
            this.step = 2;
        }
    },

    finish() {
        window.location.href = '{{ route('shopsynch.dashboard') }}';
    }
}">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2" x-text="step === 1 ? 'Setup Payouts' : 'Verify Identity'"></h1>
        <p class="text-sm text-gray-500" x-text="step === 1 ? 'Where should we send your money?' : 'Just to keep your account secure.'"></p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" class="flex-1 flex flex-col space-y-5" x-transition.opacity>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bankName" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Select a bank</option>
                <option value="gtb">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="checkAccountNumber()" maxlength="10" placeholder="0123456789" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
        </div>

        <div x-show="isResolving" class="text-sm text-blue-600 font-medium animate-pulse">
            Resolving account details...
        </div>

        <div x-show="accountName" class="bg-green-50 border border-green-200 rounded-lg p-3" style="display: none;">
            <p class="text-xs text-green-800 uppercase font-bold mb-1">Verified Account Name</p>
            <p class="text-lg text-green-900 font-medium" x-text="accountName"></p>
        </div>

        <div class="mt-auto pt-6">
            <p class="text-xs text-gray-500 mb-4 text-center">For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
            <button @click="nextStep()" :disabled="!accountName" :class="accountName ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-300 cursor-not-allowed'" class="w-full text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" class="flex-1 flex flex-col space-y-5" style="display: none;" x-transition.opacity>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional)</label>
            <input type="text" x-model="bvn" placeholder="Enter your 11-digit BVN" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
            <p class="text-xs text-gray-500 mt-2">This helps us verify you instantly.</p>
        </div>

        <div class="mt-auto pt-6 flex flex-col space-y-3">
            <button @click="finish()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg">
                Complete Setup
            </button>
            <button @click="finish()" class="w-full text-gray-500 font-medium py-3 text-sm">
                Skip for now
            </button>
        </div>
    </div>
</div>
@endsection
