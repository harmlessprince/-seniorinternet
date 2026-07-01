@extends('shopsynch.layouts.app')

@section('title', 'Onboarding')

@section('content')
<div x-data="onboarding()" class="space-y-6">
    <div class="text-center space-y-2">
        <h1 class="text-2xl font-bold">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-sm">Let's set up your payout account so you can start receiving payments instantly.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-lg border-b pb-2">1. Bank Details</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bankName" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border">
                <option value="">Select a Bank</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
                <option value="Kuda">Kuda</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount()" maxlength="10" placeholder="10-digit account number" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border">
        </div>

        <!-- Auto-Resolution Label -->
        <div x-show="resolvedName" x-cloak class="p-3 bg-green-50 border border-green-200 rounded-lg flex items-center space-x-2">
            <i class="fas fa-check-circle text-green-500"></i>
            <span class="text-sm font-medium text-green-800" x-text="resolvedName"></span>
        </div>
        <div x-show="resolving" x-cloak class="text-sm text-gray-500 italic">
            Resolving account...
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-lg border-b pb-2">2. Identity Verification</h2>
        <p class="text-xs text-gray-500">For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.</p>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but recommended)</label>
            <input type="text" x-model="bvn" placeholder="Enter BVN or NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border">
        </div>
    </div>

    <button @click="connectAccount()" :disabled="!isFormValid() || connecting" :class="{'opacity-50 cursor-not-allowed': !isFormValid() || connecting}" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl shadow-md transition duration-200 hover:bg-blue-700 flex justify-center items-center">
        <span x-show="!connecting">Connect Bank Account</span>
        <span x-show="connecting" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i> Connecting...</span>
    </button>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboarding', () => ({
            bankName: '',
            accountNumber: '',
            resolvedName: '',
            resolving: false,
            bvn: '',
            connecting: false,

            resolveAccount() {
                this.resolvedName = '';
                if (this.accountNumber.length === 10 && this.bankName) {
                    this.resolving = true;
                    // Simulate API call to Paystack/Flutterwave for account resolution
                    setTimeout(() => {
                        this.resolving = false;
                        this.resolvedName = "John Doe (Resolved from API)";
                    }, 1000);
                }
            },

            isFormValid() {
                return this.bankName !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            connectAccount() {
                if(this.isFormValid()) {
                    this.connecting = true;
                    // Simulate API call to backend
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                    }, 1500);
                }
            }
        }))
    })
</script>
@endsection
