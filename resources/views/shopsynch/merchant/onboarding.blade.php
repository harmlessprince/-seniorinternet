@extends('shopsynch.layouts.app')

@section('content')
<div x-data="{
        step: 1,
        bankName: '',
        accountNumber: '',
        resolvedName: '',
        bvnOrNin: '',
        isResolving: false,
        resolveAccount() {
            if (this.accountNumber.length === 10 && this.bankName) {
                this.isResolving = true;
                // Mock API call delay
                setTimeout(() => {
                    this.resolvedName = 'JOHN DOE (MERCHANT)';
                    this.isResolving = false;
                }, 1000);
            } else {
                this.resolvedName = '';
            }
        },
        connectAccount() {
            // Mock connection action
            this.step = 2;
        },
        completeOnboarding() {
            window.location.href = '{{ route('shopsynch.merchant.dashboard') }}';
        }
    }" class="flex-1 flex flex-col p-6">

    <!-- Header -->
    <div class="mb-8 text-center mt-8">
        <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
        <p class="text-gray-500 text-sm mt-2">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity class="flex-1 flex flex-col">
        <div class="space-y-5 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select x-model="bankName" @change="resolveAccount" class="w-full rounded-lg border-gray-300 border px-4 py-3 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
                    <option value="">Select a bank...</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">Guaranty Trust Bank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">OPay</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="0123456789" class="w-full rounded-lg border-gray-300 border px-4 py-3 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
            </div>

            <div x-show="isResolving" class="text-sm text-gray-500 flex items-center space-x-2">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Resolving account...</span>
            </div>

            <div x-show="resolvedName !== '' && !isResolving" class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-check-circle text-primary"></i>
                    <p class="text-sm font-medium text-primary" x-text="resolvedName"></p>
                </div>
                <p class="text-xs text-green-700 mt-2 leading-relaxed">
                    For compliance and security, your payouts will be matched and sent precisely to <strong x-text="resolvedName"></strong>.
                </p>
            </div>
        </div>

        <div class="mt-auto pt-6">
            <button @click="connectAccount" :disabled="!resolvedName" :class="{ 'opacity-50 cursor-not-allowed': !resolvedName }" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-md shadow-primary/30 transition-transform active:scale-95">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: KYC Verification -->
    <div x-show="step === 2" style="display: none;" x-transition.opacity class="flex-1 flex flex-col">
        <div class="space-y-5 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-center mb-4">
                <div class="w-12 h-12 bg-blue-50 text-secondary rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-shield-alt text-xl"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-800">Identity Verification</h2>
                <p class="text-sm text-gray-500 mt-1">To ensure your safety on ShopSynch.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional)</label>
                <input type="text" x-model="bvnOrNin" placeholder="Enter your 11-digit BVN or NIN" class="w-full rounded-lg border-gray-300 border px-4 py-3 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
                <p class="text-xs text-gray-400 mt-2">This helps us verify the account matches your name instantly.</p>
            </div>
        </div>

        <div class="mt-auto pt-6 space-y-3">
            <button @click="completeOnboarding" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-md shadow-primary/30 transition-transform active:scale-95">
                Complete Verification
            </button>
            <button @click="completeOnboarding" class="w-full bg-transparent text-gray-500 font-medium py-4 rounded-xl transition-colors hover:bg-gray-100">
                Skip for now
            </button>
        </div>
    </div>
</div>
@endsection