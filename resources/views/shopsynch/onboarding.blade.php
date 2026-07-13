@extends('shopsynch.layouts.app')

@section('content')
<div x-data="onboarding()" class="flex-grow flex flex-col p-6 pt-12 overflow-y-auto hide-scrollbar">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">ShopSynch</h1>
        <p class="text-gray-500">Let's set up your payouts</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" class="flex-grow flex flex-col">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex-grow">
            <h2 class="text-xl font-semibold mb-6">Where should we send your money?</h2>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
                    <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border">
                        <option value="">Select a bank...</option>
                        <option value="gtbank">Guaranty Trust Bank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
                    <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border font-mono text-lg tracking-widest text-center">
                </div>

                <!-- Auto-Resolution Mock -->
                <div x-show="resolvedName" class="p-4 bg-green-50 border border-green-100 rounded-lg flex items-center space-x-3 transition-all duration-300">
                    <div class="flex-shrink-0 text-green-500">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-green-900" x-text="resolvedName"></p>
                        <p class="text-xs text-green-600">Account verified</p>
                    </div>
                </div>

                <div class="text-xs text-gray-500 bg-blue-50 p-3 rounded flex items-start space-x-2">
                    <i class="fa-solid fa-shield-halved text-blue-500 mt-0.5"></i>
                    <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.</p>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <button @click="nextStep()" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center">
                <span x-show="!loading">Connect Bank Account</span>
                <i x-show="loading" class="fa-solid fa-spinner fa-spin"></i>
            </button>
        </div>
    </div>

    <!-- Step 2: Verification (Optional) -->
    <div x-show="step === 2" x-cloak class="flex-grow flex flex-col">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex-grow">
            <div class="flex items-center space-x-3 mb-6">
                <button @click="step = 1" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <h2 class="text-xl font-semibold">Verify Identity</h2>
            </div>

            <p class="text-sm text-gray-600 mb-6">To complete your KYC and lift transfer limits, please provide your BVN or NIN. This must match the name on your bank account.</p>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">BVN or NIN</label>
                    <input type="text" x-model="bvn" placeholder="Enter 11-digit number" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border font-mono text-lg tracking-widest text-center">
                </div>
            </div>
        </div>

        <div class="mt-6 space-y-3">
            <button @click="finish()" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center">
                <span x-show="!loading">Verify & Complete</span>
                <i x-show="loading" class="fa-solid fa-spinner fa-spin"></i>
            </button>
            <button @click="finish()" class="w-full bg-white text-gray-700 font-semibold py-4 rounded-xl shadow-sm border border-gray-200 active:scale-95 transition-transform">
                Skip for now
            </button>
        </div>
    </div>

</div>

<script>
    function onboarding() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: '',
            bvn: '',
            loading: false,

            checkAccount() {
                // Mock resolution logic
                if (this.accountNumber.length === 10 && this.bank) {
                    // Simulate API delay
                    setTimeout(() => {
                        this.resolvedName = "JANE DOE BUSINESS ENT.";
                    }, 500);
                } else {
                    this.resolvedName = '';
                }
            },

            nextStep() {
                if (!this.resolvedName) return;
                this.loading = true;
                setTimeout(() => {
                    this.loading = false;
                    this.step = 2;
                }, 800);
            },

            finish() {
                this.loading = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1000);
            }
        }
    }
</script>
@endsection
