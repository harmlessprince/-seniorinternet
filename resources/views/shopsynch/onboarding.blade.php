@extends('shopsynch.layout')

@section('header')
    <div class="flex-1 text-center font-bold text-lg text-gray-800">
        Setup Payouts
    </div>
@endsection

@section('content')
<div class="p-6 space-y-6" x-data="onboardingData()">

    <div class="text-center">
        <h2 class="text-xl font-bold text-gray-800">Where should we send your money?</h2>
        <p class="text-gray-500 text-sm mt-2">Connect your bank account to start receiving payments instantly.</p>
    </div>

    <!-- Bank Details Form -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bank" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value="" disabled>Select a bank</option>
                <option value="gtbank">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" maxlength="10" placeholder="e.g. 0123456789"
                class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <!-- Auto-Resolution Label -->
        <div x-show="isResolving" class="text-sm text-blue-500 flex items-center">
            <i class="fas fa-spinner fa-spin mr-2"></i> Verifying account...
        </div>
        <div x-show="resolvedName" class="p-3 bg-green-50 border border-green-100 rounded-lg text-sm text-green-700 flex items-center">
            <i class="fas fa-check-circle mr-2"></i> <span x-text="resolvedName"></span>
        </div>

        <!-- Verification (Optional) -->
        <div class="pt-4 border-t border-gray-100 mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Recommended)</label>
            <p class="text-xs text-gray-500 mb-2">To instantly verify the account holder matches your name.</p>
            <input type="text" x-model="verificationId" placeholder="Enter your 11-digit BVN or NIN"
                class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

    </div>

    <!-- KYC Disclaimer -->
    <p class="text-xs text-gray-500 text-center px-4">
        <i class="fas fa-shield-alt mr-1"></i> For compliance and security, your payouts will be matched and sent precisely to <span class="font-semibold" x-text="resolvedName || 'your verified account'"></span>.
    </p>

    <!-- Connect Button -->
    <button @click="connectBank" :disabled="!isReady"
        class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-md transition transform active:scale-95 flex justify-center items-center disabled:opacity-50 disabled:cursor-not-allowed">
        <span x-show="!isConnecting">Connect Bank Account</span>
        <span x-show="isConnecting"><i class="fas fa-spinner fa-spin mr-2"></i> Connecting...</span>
    </button>
</div>

<script>
    function onboardingData() {
        return {
            bank: '',
            accountNumber: '',
            resolvedName: '',
            verificationId: '',
            isResolving: false,
            isConnecting: false,

            get isReady() {
                return this.bank && this.accountNumber.length === 10 && this.resolvedName;
            },

            init() {
                this.$watch('accountNumber', value => {
                    if (value.length === 10 && this.bank) {
                        this.resolveAccount();
                    } else {
                        this.resolvedName = '';
                        this.isResolving = false;
                    }
                });

                this.$watch('bank', value => {
                    if (this.accountNumber.length === 10 && value) {
                        this.resolveAccount();
                    }
                });
            },

            resolveAccount() {
                this.isResolving = true;
                this.resolvedName = '';
                // Mock API Call
                setTimeout(() => {
                    this.isResolving = false;
                    this.resolvedName = 'CHUKWUEMEKA JOHN DOE';
                }, 1000);
            },

            connectBank() {
                if (!this.isReady) return;
                this.isConnecting = true;

                // Mock API Call to save settings
                setTimeout(() => {
                    this.isConnecting = false;
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
