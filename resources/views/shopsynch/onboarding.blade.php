@extends('shopsynch.layout')

@section('content')
<div x-data="onboardingFlow()" class="flex-grow p-6 flex flex-col justify-center">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-600">Let's set up where you'll receive your money.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Bank Details</h2>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                <option value="">Select a Bank</option>
                <option value="gtbank">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <div class="mb-6 relative">
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input
                type="text"
                x-model="accountNumber"
                @input="checkAccount"
                maxlength="10"
                placeholder="1234567890"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border"
            >
            <div x-show="isResolving" class="absolute right-3 top-10 text-indigo-500">
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>

        <div x-show="resolvedName" x-transition class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
            <div class="flex-shrink-0 text-green-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-green-800 font-medium">Account Verified</p>
                <p class="text-lg font-bold text-green-900" x-text="resolvedName"></p>
            </div>
        </div>

        <p class="text-xs text-gray-500 mb-6 text-center">
            For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
        </p>

        <button
            :disabled="!resolvedName"
            @click="connectBank"
            class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
        >
            Connect Bank Account
        </button>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('onboardingFlow', () => ({
        bank: '',
        accountNumber: '',
        isResolving: false,
        resolvedName: '',

        checkAccount() {
            // Keep only numbers
            this.accountNumber = this.accountNumber.replace(/\D/g, '');
            this.resolvedName = '';

            if (this.accountNumber.length === 10 && this.bank) {
                this.isResolving = true;
                // Mock API call
                setTimeout(() => {
                    this.isResolving = false;
                    this.resolvedName = 'CHUKWUDI EMMANUEL OKAFOR';
                }, 1500);
            }
        },

        connectBank() {
            window.location.href = "{{ route('shopsynch.dashboard') }}";
        }
    }))
})
</script>
@endsection
