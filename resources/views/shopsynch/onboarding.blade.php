@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200">
    <h1 class="text-xl font-bold text-gray-800">Setup Payouts</h1>
    <p class="text-sm text-gray-500 mt-1">Connect your bank account to receive payments.</p>
</div>
@endsection

@section('content')
<div class="p-6" x-data="payoutSetup()">
    <!-- Step 1: Bank Details -->
    <div class="mb-8" x-show="step === 1">
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
            <select x-model="bank" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white text-lg">
                <option value="">Choose a bank...</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
            <input type="text" x-model="accountNumber" maxlength="10" placeholder="0000000000" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-lg tracking-widest" @input="resolveAccount">
        </div>

        <!-- Auto Resolution Alert -->
        <div x-show="resolvedName" class="mb-6 p-4 bg-green-50 rounded-lg border border-green-200 flex items-start">
            <i class="fa-solid fa-circle-check text-green-500 mt-1 mr-3"></i>
            <div>
                <p class="text-sm font-semibold text-green-800" x-text="resolvedName"></p>
                <p class="text-xs text-green-600 mt-1">Account verified successfully.</p>
            </div>
        </div>

        <div x-show="isResolving" class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200 flex items-center justify-center">
            <i class="fa-solid fa-spinner fa-spin text-indigo-500 mr-2"></i>
            <p class="text-sm text-gray-600">Verifying account...</p>
        </div>

        <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100 text-sm text-blue-800 flex items-start shadow-sm">
            <i class="fa-solid fa-shield-halved mt-0.5 mr-2 text-blue-500"></i>
            <span x-html="'For compliance and security, your payouts will be matched and sent precisely to <strong>' + (resolvedName || 'this account') + '</strong>.'"></span>
        </div>

        <button @click="nextStep" :disabled="!isResolved" :class="{'opacity-50 cursor-not-allowed': !isResolved}" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-indigo-700 transition duration-200 text-lg relative">
            <span x-show="!isLoading">Connect Bank Account</span>
            <span x-show="isLoading"><i class="fa-solid fa-spinner fa-spin"></i> Connecting...</span>
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div class="mb-8" x-show="step === 2" x-cloak>
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN (Optional)</label>
            <p class="text-sm text-gray-500 mb-4">Provide your BVN or NIN to instantly verify the account holder matches the merchant name and lift limits.</p>
            <input type="text" x-model="bvn" placeholder="Enter 11-digit BVN or NIN" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-lg tracking-widest">
        </div>

        <button @click="finishSetup" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-700 transition duration-200 text-lg relative mb-4">
            <span x-show="!isVerifying">Verify & Complete</span>
            <span x-show="isVerifying"><i class="fa-solid fa-spinner fa-spin"></i> Verifying...</span>
        </button>

        <button @click="finishSetup" class="w-full bg-transparent text-indigo-600 font-bold py-3 rounded-xl hover:bg-indigo-50 transition duration-200 text-md border border-indigo-200">
            Skip for now
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('payoutSetup', () => ({
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            isLoading: false,
            isVerifying: false,
            bvn: '',

            get isResolved() {
                return this.resolvedName !== '';
            },

            resolveAccount() {
                this.resolvedName = '';
                if (this.accountNumber.length === 10 && this.bank !== '') {
                    this.isResolving = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.isResolving = false;
                        this.resolvedName = "CHUKWUEMEKA ADEBAYO"; // Mock resolved name
                    }, 1000);
                }
            },

            nextStep() {
                this.isLoading = true;
                setTimeout(() => {
                    this.isLoading = false;
                    this.step = 2;
                }, 800);
            },

            finishSetup() {
                this.isVerifying = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1000);
            }
        }))
    })
</script>
@endsection
