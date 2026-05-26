@extends('shopsynch.layouts.app')

@section('title', 'Onboarding - ShopSynch')

@section('content')
<div class="p-6" x-data="onboardingForm()">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-800">Welcome to ShopSynch</h1>
        <p class="text-gray-500 mt-2 text-sm">Let's set up where you'll receive your money before you create your first link.</p>
    </div>

    <form @submit.prevent="submitForm">
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
            <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
                <option value="">Choose a bank...</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
                <option value="Zenith Bank">Zenith Bank</option>
            </select>
        </div>

        <div class="mb-5 relative">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
            <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="e.g. 0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">

            <div x-show="resolving" class="absolute right-3 top-[38px]">
                <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <div x-show="resolvedName" x-transition class="mt-2 p-3 bg-green-50 border border-green-200 rounded-lg flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-sm font-medium text-green-800" x-text="resolvedName"></span>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN (Optional)</label>
            <input type="text" x-model="bvn" placeholder="For instant verification" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
            <p class="text-xs text-gray-500 mt-2">Providing this helps avoid future KYC limitations.</p>
        </div>

        <div class="bg-blue-50 border border-blue-100 p-4 rounded-lg mb-8">
            <p class="text-xs text-blue-800 leading-relaxed">
                <strong>KYC Disclaimer:</strong> For compliance and security, your payouts will be matched and sent precisely to <span class="font-semibold" x-text="resolvedName || 'the resolved account name'"></span>.
            </p>
        </div>

        <button type="submit" :disabled="!isFormValid" class="w-full bg-black text-white font-bold py-4 px-4 rounded-lg shadow disabled:opacity-50 disabled:cursor-not-allowed transition-colors hover:bg-gray-800">
            Connect Bank Account
        </button>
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

            get isFormValid() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            checkAccount() {
                this.resolvedName = '';
                // Only resolve if bank is selected and we have 10 digits
                if (this.bank && this.accountNumber.length === 10) {
                    this.resolving = true;
                    // Mock API call to Paystack Bank Resolution
                    setTimeout(() => {
                        this.resolving = false;
                        this.resolvedName = 'JOHN DOE CHUKWU'; // Mock resolved name
                    }, 1000);
                }
            },

            submitForm() {
                if (this.isFormValid) {
                    // Navigate to dashboard
                    window.location.href = '/shopsynch/dashboard';
                }
            }
        }))
    })
</script>
@endsection
