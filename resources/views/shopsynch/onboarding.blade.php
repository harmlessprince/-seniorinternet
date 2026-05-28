@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboardingFlow()" class="p-6 pt-12 flex flex-col h-full min-h-screen relative bg-white">

    <!-- Progress Indicator -->
    <div class="mb-8">
        <div class="flex justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Step <span x-text="step"></span> of 2</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-1.5">
            <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-300" :style="'width: ' + (step == 1 ? '50%' : '100%')"></div>
        </div>
    </div>

    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2" x-text="step === 1 ? 'Setup Payouts' : 'Verify Identity'"></h1>
        <p class="text-gray-500 text-sm" x-text="step === 1 ? 'Where should we send your money when customers pay?' : 'A quick check to keep your account secure.'"></p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity class="flex-grow">
        <div class="space-y-6">
            <!-- Bank Selection -->
            <div>
                <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <select id="bank" x-model="bank" class="w-full border-gray-300 border rounded-lg px-4 py-3 text-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="" disabled>Choose your bank</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
            </div>

            <!-- Account Number -->
            <div>
                <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" id="account_number" x-model="accountNumber" maxlength="10" placeholder="0123456789"
                       class="w-full border-gray-300 border rounded-lg px-4 py-3 text-xl tracking-widest font-mono text-center focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Auto-Resolved Name (Mock) -->
            <div x-show="accountNumber.length === 10 && bank !== ''" x-transition class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start space-x-3 mt-4">
                <svg class="h-6 w-6 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="text-sm font-medium text-green-800">Account Verified</p>
                    <p class="text-lg font-bold text-green-900 mt-1">OLUWAJULES CHUKWUEMEKA</p>
                </div>
            </div>

            <div class="text-xs text-gray-400 text-center mt-6">
                <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.</p>
            </div>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity style="display: none;" class="flex-grow">
        <div class="space-y-6">
            <div>
                <label for="bvn_nin" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" id="bvn_nin" x-model="bvnNin" placeholder="Enter 11 digits" maxlength="11"
                       class="w-full border-gray-300 border rounded-lg px-4 py-3 text-lg focus:ring-blue-500 focus:border-blue-500">
                <p class="text-xs text-gray-500 mt-2">This is required by CBN regulations to verify your identity. Your data is encrypted and secure.</p>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Actions -->
    <div class="mt-auto pt-6 pb-6 bg-white w-full">
        <button
            @click="nextStep()"
            :disabled="!isStepValid()"
            class="w-full bg-blue-600 text-white rounded-xl py-4 font-bold text-lg shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition-colors focus:outline-none focus:ring-4 focus:ring-blue-300"
            x-text="step === 1 ? 'Continue' : 'Connect Bank Account'"
        >
        </button>
        <button x-show="step === 2" @click="step = 1" class="w-full mt-3 text-gray-500 font-medium py-2">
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
            bvnNin: '',

            isStepValid() {
                if (this.step === 1) {
                    return this.bank !== '' && this.accountNumber.length === 10;
                }
                if (this.step === 2) {
                    return this.bvnNin.length >= 10;
                }
                return false;
            },

            nextStep() {
                if (this.step === 1 && this.isStepValid()) {
                    this.step = 2;
                } else if (this.step === 2 && this.isStepValid()) {
                    // Redirect to dashboard
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }
            }
        }
    }
</script>
@endsection
