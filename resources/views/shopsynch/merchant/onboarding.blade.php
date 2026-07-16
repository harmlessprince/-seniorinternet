@extends('shopsynch.layouts.app')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Setup Payouts</h1>
@endsection

@section('content')
<div class="px-4 py-6" x-data="onboardingForm()">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Where should we send your money?</h2>
        <p class="text-gray-600 text-sm">Before creating your first link, connect your bank account to receive automated payouts.</p>
    </div>

    <form @submit.prevent="submitForm" class="space-y-5">
        <!-- Bank Selection -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Select Bank</label>
            <div class="relative">
                <select x-model="bank" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none">
                    <option value="" disabled>Choose your bank</option>
                    <option value="gtb">Guaranty Trust Bank (GTB)</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">OPay</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="kuda">Kuda Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>

        <!-- Account Number -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Account Number</label>
            <input
                type="text"
                x-model="accountNumber"
                @input="checkAccountResolution"
                placeholder="10-digit account number"
                maxlength="10"
                class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3"
            >
        </div>

        <!-- Auto-Resolution State -->
        <div x-show="resolving" class="flex items-center text-sm text-blue-600" style="display: none;">
            <i class="fas fa-circle-notch fa-spin mr-2"></i> Verifying account details...
        </div>

        <div x-show="resolvedName" class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-start" style="display: none;">
            <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2"></i>
            <div>
                <p class="text-sm font-medium text-green-900" x-text="resolvedName"></p>
                <p class="text-xs text-green-700 mt-1">Matched successfully.</p>
            </div>
        </div>

        <!-- KYC / Verification (Optional) -->
        <div class="pt-4 border-t border-gray-200">
            <label class="block text-sm font-semibold text-gray-700 mb-1">BVN / NIN (Optional)</label>
            <p class="text-xs text-gray-500 mb-2">Recommended for higher transaction limits.</p>
            <input
                type="text"
                x-model="bvn"
                placeholder="Enter 11-digit BVN"
                maxlength="11"
                class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3"
            >
        </div>

        <!-- Disclaimer -->
        <div class="bg-gray-50 p-3 rounded-lg flex items-start mt-4">
            <i class="fas fa-shield-alt text-gray-400 mt-0.5 mr-2"></i>
            <p class="text-xs text-gray-500">
                For compliance and security, your payouts will be sent precisely to the verified account name above.
            </p>
        </div>

        <!-- Submit -->
        <div class="pt-4 pb-8">
            <button
                type="submit"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-lg px-5 py-3.5 text-center transition flex justify-center items-center"
                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid }"
                :disabled="!isFormValid || loading"
            >
                <span x-show="!loading">Connect Bank Account</span>
                <span x-show="loading" style="display: none;">
                    <i class="fas fa-circle-notch fa-spin mr-2"></i> Connecting...
                </span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingForm', () => ({
            bank: '',
            accountNumber: '',
            bvn: '',
            resolving: false,
            resolvedName: '',
            loading: false,

            get isFormValid() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            checkAccountResolution() {
                // Reset resolved name if they change the number
                this.resolvedName = '';

                // Only mock resolution if we have a bank and 10 digits
                if (this.bank && this.accountNumber.length === 10) {
                    this.resolving = true;

                    // Simulate API call to Paystack account resolution
                    setTimeout(() => {
                        this.resolving = false;
                        this.resolvedName = "CHUKWUEMEKA JOHN DOE"; // Mock name
                    }, 1200);
                }
            },

            submitForm() {
                if (!this.isFormValid) return;

                this.loading = true;

                // Simulate saving data and redirecting
                setTimeout(() => {
                    this.loading = false;
                    window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                }, 1500);
            }
        }))
    })
</script>
@endsection
