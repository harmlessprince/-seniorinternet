@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col" x-data="onboardingData()">
    <!-- Header -->
    <div class="px-6 py-8 bg-blue-600 text-white">
        <h1 class="text-2xl font-bold mb-2">Welcome to ShopSynch</h1>
        <p class="text-blue-100 text-sm">Let's set up your payouts so you can start selling on WhatsApp instantly.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div class="p-6 flex-1 bg-gray-50" x-show="step === 1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fa-solid fa-building-columns text-blue-500 mr-2"></i> Bank Details
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                    <select x-model="bank" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-800 text-base appearance-none">
                        <option value="" disabled>Select your bank</option>
                        <option value="gtb">GTBank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                        <option value="zenith">Zenith Bank</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="10 digit account number" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-800 text-base" inputmode="numeric">
                </div>

                <!-- Auto-Resolution Simulation -->
                <div x-show="isResolving" class="text-sm text-gray-500 flex items-center py-2 animate-pulse">
                    <i class="fa-solid fa-spinner fa-spin mr-2"></i> Verifying account...
                </div>

                <div x-show="accountName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-start">
                    <i class="fa-solid fa-circle-check text-green-500 mt-0.5 mr-2"></i>
                    <div>
                        <p class="text-sm font-medium text-green-800" x-text="accountName"></p>
                        <p class="text-xs text-green-600 mt-1">Verified via Paystack</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 rounded-lg p-4 mb-6 border border-blue-100 flex items-start">
            <i class="fa-solid fa-shield-halved text-blue-500 mt-0.5 mr-3"></i>
            <p class="text-xs text-blue-800">
                For compliance and security, your payouts will be matched and sent precisely to <span class="font-semibold" x-text="accountName || 'your verified account'"></span>.
            </p>
        </div>

        <button
            @click="nextStep"
            :disabled="!isValidStep1"
            :class="isValidStep1 ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
            class="w-full py-3.5 rounded-lg font-semibold text-base transition-colors duration-200 flex justify-center items-center">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div class="p-6 flex-1 bg-gray-50" x-show="step === 2" style="display: none;">
        <button @click="step = 1" class="text-gray-500 mb-4 hover:text-gray-800 flex items-center text-sm font-medium">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back
        </button>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-2 flex items-center">
                <i class="fa-solid fa-id-card text-blue-500 mr-2"></i> Identity Verification
            </h2>
            <p class="text-sm text-gray-500 mb-4">Recommended to lift transaction limits and build buyer trust.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional)</label>
                    <input type="text" x-model="bvn" placeholder="Enter 11 digit BVN/NIN" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-800 text-base" inputmode="numeric">
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <button
                @click="completeOnboarding"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white shadow-md py-3.5 rounded-lg font-semibold text-base transition-colors duration-200 flex justify-center items-center">
                <span x-show="!isSubmitting">Complete Setup</span>
                <span x-show="isSubmitting"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Saving...</span>
            </button>
            <button
                @click="completeOnboarding"
                :disabled="isSubmitting"
                class="w-full bg-transparent text-gray-500 hover:text-gray-700 py-3.5 rounded-lg font-medium text-sm transition-colors duration-200">
                Skip for now
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingData', () => ({
            step: 1,
            bank: '',
            accountNumber: '',
            accountName: '',
            isResolving: false,
            bvn: '',
            isSubmitting: false,

            get isValidStep1() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.accountName !== '';
            },

            checkAccount() {
                // Keep it to numeric only
                this.accountNumber = this.accountNumber.replace(/\D/g,'');

                this.accountName = ''; // Reset

                if (this.accountNumber.length === 10 && this.bank) {
                    this.isResolving = true;
                    // Simulate API call for bank resolution
                    setTimeout(() => {
                        this.isResolving = false;
                        // Mock resolved names based on last digit just for demo
                        const mockNames = ['CHUKWUEMEKA OBI', 'BOLA TINUBU', 'AISHA BUHARI', 'JOHN DOE', 'JANE SMITH'];
                        const lastDigit = parseInt(this.accountNumber.slice(-1)) || 0;
                        this.accountName = mockNames[lastDigit % mockNames.length] + ' (Merchant)';
                    }, 1200);
                }
            },

            nextStep() {
                if (this.isValidStep1) {
                    this.step = 2;
                }
            },

            completeOnboarding() {
                this.isSubmitting = true;
                // Simulate saving process
                setTimeout(() => {
                    // Navigate to dashboard
                    window.location.href = '/shopsynch/dashboard';
                }, 1000);
            }
        }));
    });
</script>
@endsection
