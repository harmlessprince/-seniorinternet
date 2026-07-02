@extends('shopsynch.layout')

@section('title', 'ShopSynch - Merchant Onboarding')

@section('content')
<div x-data="onboardingFlow()" class="p-6 h-full flex flex-col">
    <!-- Header -->
    <div class="mb-8 text-center pt-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4 shadow-sm">
            <i class="fa-solid fa-store text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-600 text-sm">Let's set up where you'll receive your money before you start selling.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity.duration.300ms class="flex-grow flex flex-col">
        <h2 class="text-xl font-semibold mb-6">Step 1: Bank Details</h2>

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <div class="relative">
                    <select x-model="bankName" class="w-full border-gray-300 border rounded-lg py-3 px-4 appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm transition-colors text-base">
                        <option value="">Choose a bank...</option>
                        <option value="access">Access Bank</option>
                        <option value="gtbank">GTBank</option>
                        <option value="moniepoint">Moniepoint</option>
                        <option value="opay">Opay</option>
                        <option value="zenith">Zenith Bank</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccountLength" inputmode="numeric" maxlength="10" placeholder="e.g. 0123456789" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium tracking-wide">
            </div>

            <!-- Auto-resolved name -->
            <div x-show="resolvedName" x-transition class="p-4 bg-green-50 border border-green-200 rounded-lg flex items-start space-x-3 shadow-sm mt-2">
                <i class="fa-solid fa-circle-check text-green-500 mt-0.5"></i>
                <div>
                    <p class="text-xs text-green-600 font-medium uppercase tracking-wider mb-0.5">Account Verified</p>
                    <p class="text-sm font-bold text-gray-900" x-text="resolvedName"></p>
                </div>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg flex items-start space-x-3 mt-4">
                <i class="fa-solid fa-shield-halved text-blue-500 mt-1 flex-shrink-0"></i>
                <p class="text-xs text-blue-800 leading-relaxed">
                    <strong>Secure & Compliant:</strong> For your security, your payouts will be matched and sent precisely to the verified account name above.
                </p>
            </div>
        </div>

        <div class="mt-auto pt-8">
            <button @click="nextStep" :disabled="!isStep1Valid()" :class="{'opacity-50 cursor-not-allowed': !isStep1Valid()}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all flex items-center justify-center text-lg">
                <span x-show="!isLoading">Connect Bank Account</span>
                <i x-show="isLoading" class="fa-solid fa-spinner fa-spin text-xl"></i>
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity.duration.300ms class="flex-grow flex flex-col hidden" style="display: none;">
        <h2 class="text-xl font-semibold mb-2">Step 2: Simple Verification</h2>
        <p class="text-gray-600 text-sm mb-6">Optional but recommended to increase your transaction limits.</p>

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" x-model="verificationId" placeholder="Enter your 11-digit BVN or NIN" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium tracking-wide">
            </div>

            <div class="text-center">
                 <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-lock text-gray-400 mr-1"></i> Your data is securely encrypted.</p>
            </div>
        </div>

        <div class="mt-auto pt-8 space-y-3">
            <button @click="finish" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all text-lg">
                Complete Setup
            </button>
            <button @click="finish" class="w-full bg-white border-2 border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold py-3.5 px-6 rounded-xl transition-all">
                Skip for Now
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingFlow', () => ({
            step: 1,
            bankName: '',
            accountNumber: '',
            resolvedName: '',
            verificationId: '',
            isLoading: false,

            checkAccountLength() {
                // Mock API call to resolve account name
                if (this.accountNumber.length === 10 && this.bankName !== '') {
                    // Simulate network delay
                    setTimeout(() => {
                        this.resolvedName = 'CHUKWUDI JOHN DOE';
                    }, 500);
                } else {
                    this.resolvedName = '';
                }
            },

            isStep1Valid() {
                return this.bankName !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            nextStep() {
                if (this.isStep1Valid()) {
                    this.isLoading = true;
                    setTimeout(() => {
                        this.isLoading = false;
                        this.step = 2;
                    }, 1000);
                }
            },

            finish() {
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }));
    });
</script>
@endsection
