@extends('shopsynch.layout')

@section('title', 'ShopSynch - Connect Bank')

@section('content')
<div class="flex-grow flex flex-col justify-center px-6 py-12" x-data="onboardingData()">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Your Bank</h1>
        <p class="text-gray-500 text-sm">Where should we send your money?</p>
    </div>

    <!-- Main Form Area -->
    <div x-show="step === 1" x-transition.opacity>
        <div class="space-y-5">
            <!-- Bank Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <div class="relative">
                    <select x-model="bankName" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 text-lg py-3 pl-3 pr-10 appearance-none bg-gray-50 border">
                        <option value="">Select a Bank</option>
                        <option value="GTBank">GTBank</option>
                        <option value="Access Bank">Access Bank</option>
                        <option value="Opay">Opay</option>
                        <option value="Moniepoint">Moniepoint</option>
                        <option value="Zenith Bank">Zenith Bank</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>

            <!-- Account Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="resolveAccount" placeholder="0123456789" maxlength="10" inputmode="numeric" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 text-lg py-3 px-4 bg-gray-50 border">
            </div>

            <!-- Resolution Label -->
            <div x-show="accountNumber.length === 10" x-transition class="p-4 rounded-lg bg-blue-50 border border-blue-100 flex items-start space-x-3">
                <div class="flex-shrink-0 mt-0.5">
                    <template x-if="resolving">
                        <i class="fas fa-circle-notch fa-spin text-blue-500"></i>
                    </template>
                    <template x-if="!resolving && resolvedName">
                        <i class="fas fa-check-circle text-green-500"></i>
                    </template>
                </div>
                <div>
                    <template x-if="resolving">
                        <p class="text-sm text-blue-700 font-medium">Fetching account details...</p>
                    </template>
                    <template x-if="!resolving && resolvedName">
                        <p class="text-sm text-green-800 font-medium" x-text="resolvedName"></p>
                    </template>
                </div>
            </div>

            <!-- KYC Disclaimer -->
            <div class="text-xs text-gray-500 bg-gray-50 p-3 rounded flex items-start space-x-2">
                <i class="fas fa-shield-alt text-gray-400 mt-0.5"></i>
                <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
            </div>
        </div>

        <!-- Sticky Bottom Button -->
        <div class="mt-8">
            <button @click="nextStep" :disabled="!isStep1Valid()" :class="isStep1Valid() ? 'bg-green-600 hover:bg-green-700 text-white shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-colors flex justify-center items-center">
                <span>Continue</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity style="display: none;">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Verify Identity (Optional)</label>
                <p class="text-sm text-gray-500 mb-3">Provide your BVN or NIN to instantly verify the account holder matches your merchant name.</p>
                <div class="relative">
                    <select x-model="idType" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 pl-3 pr-10 appearance-none bg-gray-50 border mb-3">
                        <option value="bvn">Bank Verification Number (BVN)</option>
                        <option value="nin">National Identity Number (NIN)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 top-0 bottom-16 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <input type="text" x-model="idNumber" :placeholder="idType === 'bvn' ? '11-digit BVN' : '11-digit NIN'" maxlength="11" inputmode="numeric" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 text-lg py-3 px-4 bg-gray-50 border">
            </div>
        </div>

        <div class="mt-8 space-y-3">
            <button @click="finish" class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-bold text-lg shadow-md transition-colors flex justify-center items-center">
                <span>Connect Bank Account</span>
                <i class="fas fa-link ml-2"></i>
            </button>
            <button @click="step = 1" class="w-full py-3 text-gray-500 font-medium hover:text-gray-700">
                Back
            </button>
        </div>
    </div>
</div>

<script>
    function onboardingData() {
        return {
            step: 1,
            bankName: '',
            accountNumber: '',
            resolving: false,
            resolvedName: '',
            idType: 'bvn',
            idNumber: '',

            resolveAccount() {
                // Only resolve if it's 10 digits
                this.accountNumber = this.accountNumber.replace(/[^0-9]/g, '').slice(0, 10);

                if (this.accountNumber.length === 10 && this.bankName) {
                    this.resolving = true;
                    this.resolvedName = '';

                    // Mock API call
                    setTimeout(() => {
                        this.resolving = false;
                        this.resolvedName = 'JANE DOE ENTERPRISES';
                    }, 1000);
                } else {
                    this.resolving = false;
                    this.resolvedName = '';
                }
            },

            isStep1Valid() {
                return this.bankName !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            nextStep() {
                if (this.isStep1Valid()) {
                    this.step = 2;
                }
            },

            finish() {
                // Navigate to dashboard
                window.location.href = '/shopsynch/merchant/dashboard';
            }
        }
    }
</script>
@endsection
