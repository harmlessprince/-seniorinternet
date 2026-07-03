@extends('shopsynch.layouts.mobile')

@section('header_title', 'Payout Setup')

@section('content')
<div class="px-2 py-4" x-data="payoutSetup()">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Where should we send your money?</h2>
        <p class="text-gray-600 mt-2 text-sm">Add your bank details to receive payments from your smart links.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Bank Name</label>
            <select x-model="bankName" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Select your bank</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" placeholder="10-digit account number" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" maxlength="10">
        </div>

        <!-- Account Resolution display -->
        <div x-show="isResolving" class="text-sm text-blue-500 mb-4 flex items-center">
            <i class="fas fa-spinner fa-spin mr-2"></i> Verifying account...
        </div>
        <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 text-green-800 p-3 rounded-lg mb-4 text-sm flex items-start">
            <i class="fas fa-check-circle mt-0.5 mr-2"></i>
            <div>
                <span class="font-bold block" x-text="resolvedName"></span>
                <span class="text-xs text-green-700 mt-1">For compliance and security, your payouts will be matched and sent precisely to this name.</span>
            </div>
        </div>
        <div x-show="resolutionError" x-transition class="bg-red-50 border border-red-200 text-red-800 p-3 rounded-lg mb-4 text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i> Could not verify account. Please check the number.
        </div>
    </div>

    <!-- Step 2: Verification (Optional) -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-8" x-show="resolvedName">
        <h3 class="font-bold text-gray-800 mb-2">Verification (Recommended)</h3>
        <p class="text-xs text-gray-500 mb-4">Provide your BVN or NIN to speed up your KYC process.</p>
        <div class="mb-4">
            <input type="text" x-model="bvn" placeholder="11-digit BVN or NIN" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" maxlength="11">
        </div>
    </div>

    <button @click="connectBank" :disabled="!resolvedName" :class="!resolvedName ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 shadow-lg'" class="w-full text-white font-bold py-4 rounded-xl transition-all">
        <span x-show="!isConnecting">Connect Bank Account</span>
        <span x-show="isConnecting"><i class="fas fa-spinner fa-spin mr-2"></i> Connecting...</span>
    </button>
</div>

<script>
    function payoutSetup() {
        return {
            bankName: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            resolutionError: false,
            bvn: '',
            isConnecting: false,

            resolveAccount() {
                this.resolvedName = '';
                this.resolutionError = false;

                if (this.accountNumber.length === 10 && this.bankName) {
                    this.isResolving = true;
                    // Mocking API call
                    setTimeout(() => {
                        this.isResolving = false;
                        if (this.accountNumber.startsWith('0')) {
                            this.resolvedName = 'CHUKWUDI JOHN DOE';
                        } else if (this.accountNumber.startsWith('1')) {
                            this.resolutionError = true;
                        } else {
                            this.resolvedName = 'SHOP SYNCH VENDOR ENTERPRISE';
                        }
                    }, 1000);
                }
            },

            connectBank() {
                if (!this.resolvedName) return;
                this.isConnecting = true;
                // Mock API call
                setTimeout(() => {
                    this.isConnecting = false;
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
