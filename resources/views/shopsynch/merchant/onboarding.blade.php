@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboarding()" class="flex flex-col h-full bg-white p-6 relative">

    <!-- Header -->
    <div class="mb-8 mt-4">
        <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
        <p class="text-gray-500 mt-2 text-sm">We need to know where to send your money.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" class="flex flex-col flex-grow">
        <div class="space-y-5">
            <!-- Bank Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <select x-model="bank" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="" disabled>Select your bank</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <!-- Account Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input x-model="accountNumber" type="text" placeholder="10-digit account number" maxlength="10"
                    @input="resolveAccount"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none text-lg tracking-widest">
            </div>

            <!-- Auto-Resolved Name -->
            <div x-show="isResolving" class="text-sm text-blue-600 flex items-center">
                <i class="fas fa-spinner fa-spin mr-2"></i> Resolving account...
            </div>
            <div x-show="resolvedName" class="p-3 bg-green-50 border border-green-200 rounded-lg flex items-center transition-all duration-300">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                <span class="text-sm font-semibold text-green-800" x-text="resolvedName"></span>
            </div>

            <!-- KYC Disclaimer -->
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 text-xs text-gray-600 flex items-start mt-4">
                <i class="fas fa-shield-alt text-gray-400 mt-0.5 mr-2"></i>
                <p>For compliance and security, your payouts will be matched and sent precisely to <span class="font-bold" x-text="resolvedName ? resolvedName : 'the account above'"></span>.</p>
            </div>
        </div>

        <div class="mt-auto pt-6">
            <button @click="nextStep" :disabled="!resolvedName"
                class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition-opacity">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-cloak class="flex flex-col flex-grow">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional)</label>
                <input x-model="bvn" type="text" placeholder="Enter 11-digit BVN or NIN"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <p class="text-xs text-gray-500 mt-2">Recommended: Instantly verify your identity to increase transaction limits.</p>
            </div>
        </div>

        <div class="mt-auto pt-6 flex flex-col space-y-3">
            <button @click="finish"
                class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg transition-opacity">
                Complete Setup
            </button>
            <button @click="finish" class="w-full text-gray-500 font-medium py-3 text-sm">
                Skip for now
            </button>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('onboarding', () => ({
        step: 1,
        bank: '',
        accountNumber: '',
        isResolving: false,
        resolvedName: '',
        bvn: '',

        resolveAccount() {
            // Mocking bank resolution
            this.resolvedName = '';
            this.accountNumber = this.accountNumber.replace(/\D/g,''); // only allow digits
            if (this.accountNumber.length === 10 && this.bank) {
                this.isResolving = true;
                setTimeout(() => {
                    this.isResolving = false;
                    this.resolvedName = "CHUKWUEMEKA O. ADEBAYO"; // Mock resolved name
                }, 1000);
            }
        },

        nextStep() {
            if(this.resolvedName) {
                this.step = 2;
            }
        },

        finish() {
            window.location.href = "{{ route('shopsynch.dashboard') }}";
        }
    }))
})
</script>
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
