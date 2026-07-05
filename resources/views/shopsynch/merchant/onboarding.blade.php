@extends('shopsynch.layouts.app')

@section('title', 'Onboarding')

@section('content')
<div class="p-6" x-data="onboardingFlow()">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-900">Welcome to ShopSynch</h1>
        <p class="text-sm text-gray-500 mt-2">Let's set up your payouts so you can start receiving money.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Bank Details</h2>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-white">
                    <option value="" disabled>Select a bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div class="mb-4 relative">
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" maxlength="10" @input="resolveAccount" placeholder="10-digit account number" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900 text-lg tracking-wide">
                <div x-show="resolving" class="absolute right-3 top-10">
                    <i class="fas fa-spinner fa-spin text-blue-500"></i>
                </div>
            </div>

            <!-- Resolved Account Name -->
            <div x-show="accountName" x-transition.opacity class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4 flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <div>
                    <p class="text-xs text-green-700 font-medium uppercase tracking-wider">Account Found</p>
                    <p class="text-sm font-bold text-green-900" x-text="accountName"></p>
                </div>
            </div>

            <p class="text-xs text-gray-500 italic mb-6">
                <i class="fas fa-lock mr-1 text-gray-400"></i> For compliance and security, your payouts will be matched and sent precisely to the resolved name.
            </p>

            <button @click="nextStep" :disabled="!accountName" :class="{'opacity-50 cursor-not-allowed': !accountName}" class="w-full bg-black text-white font-semibold rounded-lg p-4 shadow-md transition transform active:scale-95">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity style="display: none;">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center mb-4">
                <button @click="step = 1" class="text-gray-400 hover:text-gray-600 mr-3">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <h2 class="text-lg font-semibold text-gray-800">Verify Identity</h2>
            </div>

            <p class="text-sm text-gray-600 mb-5">To finalize your setup, please provide your BVN or NIN to verify it matches the account holder name: <strong><span x-text="accountName"></span></strong>.</p>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" x-model="verificationId" placeholder="11-digit ID" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900 text-lg tracking-wide">
            </div>

            <button @click="finish" :disabled="verificationId.length < 11" :class="{'opacity-50 cursor-not-allowed': verificationId.length < 11}" class="w-full bg-green-600 text-white font-semibold rounded-lg p-4 shadow-md transition transform active:scale-95 flex justify-center items-center">
                <span x-show="!finishing">Complete Setup</span>
                <i x-show="finishing" class="fas fa-spinner fa-spin"></i>
            </button>

            <div class="mt-4 text-center">
                <button @click="skip" class="text-sm text-gray-500 font-medium underline">Skip for now</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingFlow', () => ({
            step: 1,
            bank: '',
            accountNumber: '',
            accountName: '',
            resolving: false,
            verificationId: '',
            finishing: false,

            resolveAccount() {
                // Mock resolution logic
                this.accountName = '';
                if (this.accountNumber.length === 10 && this.bank) {
                    this.resolving = true;
                    setTimeout(() => {
                        this.accountName = "CHUKWUEMEKA O. VENDOR";
                        this.resolving = false;
                    }, 800);
                }
            },

            nextStep() {
                if (this.accountName) {
                    this.step = 2;
                }
            },

            finish() {
                if (this.verificationId.length >= 11) {
                    this.finishing = true;
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.dashboard') }}";
                    }, 1000);
                }
            },

            skip() {
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }))
    });
</script>
@endsection