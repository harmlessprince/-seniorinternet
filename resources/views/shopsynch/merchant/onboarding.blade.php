@extends('shopsynch.layouts.main')

@section('title', 'Onboarding')

@section('header')
    <div class="flex items-center space-x-3">
        <div class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center font-bold text-lg shadow-sm">
            <i class="fa-solid fa-store"></i>
        </div>
        <h1 class="text-xl font-bold text-gray-800 tracking-tight">ShopSynch</h1>
    </div>
@endsection

@section('content')
<div x-data="onboardingFlow()" class="h-full flex flex-col justify-center">

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity.duration.300ms class="space-y-6">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold text-gray-900 mb-2">Where should we send your money?</h2>
            <p class="text-gray-500 text-sm">Set up your payout account to start generating payment links instantly.</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Bank Name</label>
                <div class="relative">
                    <select x-model="bankName" class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-900 text-lg rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 pr-10 shadow-sm transition-colors">
                        <option value="" disabled selected>Select your bank</option>
                        <option value="GTBank">GTBank</option>
                        <option value="Access Bank">Access Bank</option>
                        <option value="Opay">Opay</option>
                        <option value="Moniepoint">Moniepoint</option>
                        <option value="First Bank">First Bank</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Account Number</label>
                <input x-model="accountNumber" @input="checkAccountResolution" type="tel" maxlength="10" placeholder="0123456789" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-lg rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors font-mono tracking-widest placeholder-gray-300">
            </div>

            <!-- Auto-Resolution State -->
            <div x-show="resolving" class="flex items-center space-x-2 text-indigo-600 text-sm font-medium py-2">
                <i class="fa-solid fa-circle-notch fa-spin"></i>
                <span>Verifying account...</span>
            </div>

            <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-start space-x-3">
                <i class="fa-solid fa-circle-check text-green-600 mt-0.5 text-lg"></i>
                <div>
                    <p class="text-xs font-bold text-green-800 uppercase tracking-wider mb-1">Account Verified</p>
                    <p class="text-sm text-green-900 font-medium" x-text="resolvedName"></p>
                </div>
            </div>
        </div>

        <div class="bg-indigo-50 rounded-xl p-4 flex items-start space-x-3">
            <i class="fa-solid fa-shield-halved text-indigo-600 mt-1"></i>
            <p class="text-xs text-indigo-900 leading-relaxed">
                <strong>Secure KYC:</strong> For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.
            </p>
        </div>

        <button @click="goToStep(2)" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition-all shadow-md active:scale-95">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity.duration.300ms style="display: none;" class="space-y-6">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-check text-2xl text-green-600"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-2">Account Connected!</h2>
            <p class="text-gray-500 text-sm">One last quick step to verify your identity.</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">BVN or NIN (Optional)</label>
                <input type="tel" placeholder="Enter 11 digits" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-lg rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors font-mono tracking-widest placeholder-gray-300">
                <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-lock text-gray-400 mr-1"></i> Secured via Paystack Identity</p>
            </div>
        </div>

        <div class="space-y-3">
            <button @click="finishOnboarding()" class="w-full text-white bg-gray-900 hover:bg-black focus:ring-4 focus:ring-gray-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition-all shadow-md active:scale-95">
                Complete Verification
            </button>
            <button @click="finishOnboarding()" class="w-full text-gray-500 hover:text-gray-800 font-medium rounded-xl text-sm px-5 py-3 text-center transition-all">
                Skip for now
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
            resolving: false,
            resolvedName: '',

            checkAccountResolution() {
                // Mock resolution logic
                this.resolvedName = '';
                if (this.accountNumber.length === 10 && this.bankName) {
                    this.resolving = true;
                    // Simulate API delay
                    setTimeout(() => {
                        this.resolving = false;
                        this.resolvedName = 'CHUKWUEMEKA O. FASHION STORE'; // Mock name
                    }, 800);
                } else {
                    this.resolving = false;
                }
            },

            goToStep(stepNum) {
                this.step = stepNum;
            },

            finishOnboarding() {
                // Navigate to dashboard
                window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
            }
        }))
    })
</script>
@endsection
