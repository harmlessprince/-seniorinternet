@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboardingFlow()" class="flex flex-col h-full bg-white flex-grow">
    <!-- Header -->
    <div class="px-6 py-8 pb-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-gray-500 text-sm">Where should we send your money when customers pay?</p>
    </div>

    <!-- Main Content -->
    <div class="flex-grow px-6 py-4 overflow-y-auto">

        <!-- Step 1: Bank Details -->
        <div x-show="step === 1" x-transition.opacity.duration.300ms>
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                    <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border bg-white appearance-none" required>
                        <option value="" disabled selected>Select Bank</option>
                        <option value="gtb">GTBank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                        <option value="kuda">Kuda Bank</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="10-digit number" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border" required>
                </div>

                <!-- Auto-Resolved Name -->
                <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start mt-2">
                    <svg class="h-5 w-5 text-green-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <p class="text-sm font-medium text-green-800" x-text="resolvedName"></p>
                    </div>
                </div>

                <div x-show="resolvedName" class="text-xs text-gray-500 mt-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <p><strong>Disclaimer:</strong> For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.</p>
                </div>
            </div>

            <div class="mt-8">
                <button @click="nextStep()" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-semibold py-3.5 px-4 rounded-xl shadow-md transition-colors flex justify-center items-center">
                    Continue to Verification
                </button>
            </div>
        </div>

        <!-- Step 2: Verification -->
        <div x-show="step === 2" style="display: none;" x-transition.opacity.duration.300ms>
            <div class="space-y-5">
                <div class="bg-brand-50 border border-brand-100 p-4 rounded-lg mb-4">
                    <p class="text-sm text-brand-800">Please provide your BVN or NIN to instantly verify the account holder matches the merchant name.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                    <input type="text" x-model="bvn" placeholder="Enter 11 digits" maxlength="11" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border" required>
                </div>
            </div>

            <div class="mt-8 space-y-3">
                <button @click="finish()" :disabled="bvn.length < 11" :class="{'opacity-50 cursor-not-allowed': bvn.length < 11}" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-semibold py-3.5 px-4 rounded-xl shadow-md transition-colors flex justify-center items-center">
                    Connect Bank Account
                </button>
                <button @click="step = 1" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-semibold py-3.5 px-4 rounded-xl transition-colors">
                    Back
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingFlow', () => ({
            step: 1,
            accountNumber: '',
            resolvedName: '',
            bvn: '',

            resolveAccount() {
                // Mock resolution
                if (this.accountNumber.length === 10) {
                    this.resolvedName = 'CHUKWUEMEKA ADEBAYO';
                } else {
                    this.resolvedName = '';
                }
            },

            nextStep() {
                if (this.resolvedName) {
                    this.step = 2;
                }
            },

            finish() {
                if (this.bvn.length >= 11) {
                    // Redirect to dashboard after setup
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }
            }
        }))
    })
</script>
@endsection