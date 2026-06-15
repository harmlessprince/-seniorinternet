@extends('shopsynch.layout')

@section('content')
<div x-data="onboardingFlow()" class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-600">Let's set up where you'll receive your money.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition>
        <h2 class="text-xl font-semibold mb-4">Bank Details</h2>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bankName" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                <option value="" disabled>Select a Bank</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
            </select>
        </div>

        <div class="mb-4 relative">
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" maxlength="10" placeholder="10 digit account number" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">

            <div x-show="resolving" class="absolute right-3 top-10 text-blue-500">
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>

        <div x-show="resolvedName" x-transition class="mb-4 p-4 bg-green-50 rounded-lg border border-green-200">
            <p class="text-sm text-green-800 font-medium flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Account Found
            </p>
            <p class="text-lg font-bold text-gray-900 mt-1" x-text="resolvedName"></p>
        </div>

        <p class="text-xs text-gray-500 mb-6 flex items-start">
            <svg class="w-4 h-4 mr-1 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
        </p>

        <button @click="nextStep" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg shadow-md hover:bg-blue-700 transition">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: KYC -->
    <div x-show="step === 2" x-transition x-cloak>
        <button @click="step = 1" class="text-blue-600 text-sm font-medium mb-6 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back
        </button>

        <h2 class="text-xl font-semibold mb-2">Identity Verification</h2>
        <p class="text-gray-600 text-sm mb-6">Optional but recommended to increase your payout limit.</p>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Verification Type</label>
            <div class="flex space-x-4">
                <label class="flex items-center">
                    <input type="radio" value="BVN" x-model="kycType" class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-gray-300">
                    <span class="ml-2 text-gray-700">BVN</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" value="NIN" x-model="kycType" class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-gray-300">
                    <span class="ml-2 text-gray-700">NIN</span>
                </label>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-medium text-gray-700 mb-1" x-text="kycType + ' Number'"></label>
            <input type="text" x-model="kycNumber" placeholder="Enter your 11-digit number" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
        </div>

        <button @click="finish" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg shadow-md hover:bg-blue-700 transition mb-4">
            Complete Verification
        </button>

        <button @click="finish" class="w-full bg-gray-100 text-gray-600 font-bold py-4 rounded-lg hover:bg-gray-200 transition">
            Skip for now
        </button>
    </div>
</div>

<script>
    function onboardingFlow() {
        return {
            step: 1,
            bankName: '',
            accountNumber: '',
            resolving: false,
            resolvedName: null,
            kycType: 'BVN',
            kycNumber: '',

            init() {
                this.$watch('accountNumber', (value) => {
                    if (value.length === 10 && this.bankName) {
                        this.resolveAccount();
                    } else {
                        this.resolvedName = null;
                        this.resolving = false;
                    }
                });

                this.$watch('bankName', (value) => {
                    if (this.accountNumber.length === 10 && value) {
                        this.resolveAccount();
                    }
                });
            },

            resolveAccount() {
                this.resolving = true;
                this.resolvedName = null;

                // Mock API call
                setTimeout(() => {
                    this.resolving = false;
                    this.resolvedName = 'CHUKWUDI JOHN DOE';
                }, 1000);
            },

            nextStep() {
                if (this.resolvedName) {
                    this.step = 2;
                }
            },

            finish() {
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }
    }
</script>
@endsection