@extends('shopsynch.layouts.app')

@section('header_title', 'Setup Payouts')

@section('content')
<div class="px-4 py-6" x-data="onboardingForm()">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Where should we send your money?</h2>
        <p class="text-gray-600 text-sm">Add your bank details to receive payments instantly from your customers.</p>
    </div>

    <form @submit.prevent="submitForm" class="space-y-5">

        <!-- Bank Selection -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select x-model="bankName" class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none shadow-sm">
                    <option value="" disabled selected>Select your bank</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">Guaranty Trust Bank (GTB)</option>
                    <option value="moniepoint">Moniepoint Microfinance Bank</option>
                    <option value="opay">OPay</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        <!-- Account Number -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Account Number</label>
            <input
                type="text"
                x-model="accountNumber"
                @input="resolveAccount"
                maxlength="10"
                placeholder="0123456789"
                class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 shadow-sm tracking-widest font-mono"
            >
        </div>

        <!-- Auto-Resolution Label -->
        <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-start gap-3">
            <div class="mt-0.5 text-green-600">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            </div>
            <div>
                <p class="text-xs text-green-700 font-medium">Account resolved to:</p>
                <p class="text-sm font-bold text-green-900" x-text="resolvedName"></p>
            </div>
        </div>

        <!-- KYC Disclaimer -->
        <div class="bg-blue-50 p-4 rounded-lg flex gap-3 items-start border border-blue-100">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-xs text-blue-800 leading-relaxed">
                For compliance and security, your payouts will be matched and sent precisely to <span class="font-semibold" x-text="resolvedName || 'the resolved account name'"></span>.
            </p>
        </div>

        <!-- Action Button -->
        <div class="pt-4">
            <button
                type="submit"
                :disabled="!isFormValid"
                :class="isFormValid ? 'bg-blue-600 hover:bg-blue-700 shadow-md' : 'bg-gray-300 cursor-not-allowed'"
                class="w-full text-white font-bold text-lg rounded-xl px-5 py-4 transition-colors flex justify-center items-center"
            >
                Connect Bank Account
            </button>
        </div>
    </form>
</div>

<script>
    function onboardingForm() {
        return {
            bankName: '',
            accountNumber: '',
            resolvedName: '',

            get isFormValid() {
                return this.bankName !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            resolveAccount() {
                this.accountNumber = this.accountNumber.replace(/\D/g, '').substring(0, 10);

                if (this.accountNumber.length === 10 && this.bankName !== '') {
                    // Mock API Call to resolve account name
                    this.resolvedName = 'CHUKWUEMEKA ADEBOWALE M.';
                } else {
                    this.resolvedName = '';
                }
            },

            submitForm() {
                if(this.isFormValid) {
                    window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                }
            }
        }
    }
</script>
@endsection
