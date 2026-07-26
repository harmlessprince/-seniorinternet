@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboarding()" class="flex-grow flex flex-col p-6">
    <!-- Header -->
    <div class="mt-8 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Get Paid Anywhere</h1>
        <p class="text-gray-500 mt-2 text-sm leading-relaxed">
            Link your bank account to receive payouts instantly when customers pay you via ShopSynch.
        </p>
    </div>

    <!-- Bank Details Form -->
    <div class="space-y-5">
        <!-- Bank Selection -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Select Bank</label>
            <div class="relative">
                <select x-model="selectedBank" class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-4 pr-10 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary appearance-none">
                    <option value="" disabled>Choose your bank</option>
                    <template x-for="bank in banks" :key="bank.code">
                        <option :value="bank.code" x-text="bank.name"></option>
                    </template>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>

        <!-- Account Number Input -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Account Number</label>
            <input
                type="text"
                x-model="accountNumber"
                @input="checkAccountResolution"
                maxlength="10"
                placeholder="0123456789"
                class="block w-full rounded-lg border border-gray-300 bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary font-mono text-lg tracking-wider"
            >
        </div>

        <!-- Auto-Resolution State (Simulated Paystack API) -->
        <div x-show="resolving" class="flex items-center space-x-2 text-sm text-gray-500 mt-2" style="display: none;">
            <i class="fas fa-circle-notch fa-spin text-primary"></i>
            <span>Verifying account details...</span>
        </div>

        <div x-show="resolvedName" class="mt-2 p-3 bg-green-50 rounded-lg border border-green-100 flex items-start space-x-3" style="display: none;">
            <i class="fas fa-check-circle text-primary mt-0.5"></i>
            <div>
                <p class="text-sm font-semibold text-green-900" x-text="resolvedName"></p>
                <p class="text-xs text-green-700 mt-1">Verified successfully.</p>
            </div>
        </div>

        <div x-show="resolveError" class="mt-2 p-3 bg-red-50 rounded-lg border border-red-100 flex items-start space-x-3" style="display: none;">
            <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
            <div>
                <p class="text-sm font-medium text-red-800">Account not found.</p>
                <p class="text-xs text-red-600 mt-1">Please check your account number and bank.</p>
            </div>
        </div>

        <!-- Optional KYC -->
        <div class="pt-4 border-t border-gray-100 mt-6">
            <label class="block text-sm font-semibold text-gray-700 mb-1">BVN (Optional for now)</label>
            <input
                type="text"
                maxlength="11"
                placeholder="11-digit BVN"
                class="block w-full rounded-lg border border-gray-300 bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
            >
            <p class="text-xs text-gray-400 mt-2">
                <i class="fas fa-lock mr-1"></i> Your data is encrypted and secure.
            </p>
        </div>
    </div>

    <!-- KYC Disclaimer -->
    <div class="mt-auto mb-6 pt-8">
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-start space-x-3">
            <i class="fas fa-shield-alt text-gray-400 mt-1 text-lg"></i>
            <p class="text-xs text-gray-500 leading-relaxed">
                For compliance and security, your payouts will be matched and sent precisely to the verified account name above.
            </p>
        </div>

        <!-- Action Button -->
        <button
            @click="connectAccount"
            :disabled="!isReady"
            :class="isReady ? 'bg-primary hover:bg-emerald-600 shadow-md transform active:scale-95 transition-all' : 'bg-gray-300 cursor-not-allowed'"
            class="w-full text-white font-bold py-4 rounded-xl text-lg flex justify-center items-center"
        >
            <span x-show="!connecting">Connect Bank Account</span>
            <span x-show="connecting" style="display: none;"><i class="fas fa-spinner fa-spin mr-2"></i> Connecting...</span>
        </button>
    </div>
</div>

<script>
    function onboarding() {
        return {
            banks: [
                { code: '058', name: 'Guaranty Trust Bank' },
                { code: '044', name: 'Access Bank' },
                { code: '100004', name: 'Opay' },
                { code: '50515', name: 'Moniepoint MFB' },
                { code: '033', name: 'United Bank for Africa' }
            ],
            selectedBank: '',
            accountNumber: '',
            resolving: false,
            resolvedName: '',
            resolveError: false,
            connecting: false,

            get isReady() {
                return this.selectedBank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            checkAccountResolution() {
                // Reset states
                this.resolvedName = '';
                this.resolveError = false;

                // Only resolve if 10 digits and bank selected
                if (this.accountNumber.length === 10 && this.selectedBank !== '') {
                    this.resolving = true;

                    // Simulate API call delay
                    setTimeout(() => {
                        this.resolving = false;
                        // Mock resolution logic
                        if (this.accountNumber === '0000000000') {
                            this.resolveError = true;
                        } else {
                            this.resolvedName = 'CHUKWUEMEKA O. VENDOR';
                        }
                    }, 1200);
                }
            },

            connectAccount() {
                if (!this.isReady) return;

                this.connecting = true;

                // Simulate saving / API call
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
