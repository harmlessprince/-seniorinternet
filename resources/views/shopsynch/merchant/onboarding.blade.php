@extends('shopsynch.layouts.app')

@section('content')
<div x-data="onboardingFlow()" class="p-6">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-800">Setup Payouts</h1>
        <p class="text-gray-500 mt-2 text-sm">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
                <select x-model="bank" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                    <option value="">Choose a bank...</option>
                    <option value="gtb">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="10-digit account number" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Auto-Resolution Mock -->
            <div x-show="resolvedName" x-transition class="mt-4 p-3 bg-green-50 rounded-lg border border-green-100 flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                <span class="text-sm text-green-800 font-medium" x-text="resolvedName"></span>
            </div>

            <div x-show="isChecking" class="mt-4 flex items-center text-gray-500 text-sm">
                <i class="fas fa-spinner fa-spin mr-2"></i> Resolving account...
            </div>
        </div>

        <div class="text-xs text-gray-500 mb-6 text-center px-4">
            <i class="fas fa-shield-alt mr-1 text-blue-500"></i> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
        </div>

        <button @click="nextStep" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity x-cloak>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
            <h2 class="font-semibold text-gray-800 mb-4">Identity Verification</h2>
            <p class="text-sm text-gray-600 mb-4">Please provide your BVN or NIN to verify your identity matches the account holder.</p>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN</label>
                <input type="text" x-model="identityNumber" placeholder="Enter your 11-digit BVN/NIN" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <button @click="finishSetup" :disabled="!identityNumber || identityNumber.length < 11" :class="{'opacity-50 cursor-not-allowed': !identityNumber || identityNumber.length < 11}" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-green-700 transition mb-3">
            Complete Setup
        </button>
        <button @click="step = 1" class="w-full bg-gray-200 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-300 transition">
            Back
        </button>
    </div>
</div>

<script>
    function onboardingFlow() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: '',
            isChecking: false,
            identityNumber: '',

            checkAccount() {
                this.resolvedName = '';
                if (this.accountNumber.length === 10 && this.bank) {
                    this.isChecking = true;
                    // Mock API call
                    setTimeout(() => {
                        this.isChecking = false;
                        this.resolvedName = "CHUKWUEMEKA OBI";
                    }, 1000);
                }
            },

            nextStep() {
                if (this.resolvedName) {
                    this.step = 2;
                }
            },

            finishSetup() {
                if (this.identityNumber.length >= 11) {
                    window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                }
            }
        }
    }
</script>
@endsection
