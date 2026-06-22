@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col p-6 pt-12" x-data="onboardingData()">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500">Let's set up where you'll receive your money.</p>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex-grow">
        <form @submit.prevent="connectBank">
            <!-- Bank Dropdown -->
            <div class="mb-5">
                <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <div class="relative">
                    <select id="bank" x-model="bank" class="w-full pl-3 pr-10 py-3 text-base border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none shadow-sm" required>
                        <option value="" disabled>Choose a bank...</option>
                        <option value="GTBank">GTBank</option>
                        <option value="Access Bank">Access Bank</option>
                        <option value="Opay">Opay</option>
                        <option value="Moniepoint">Moniepoint</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <!-- Account Number -->
            <div class="mb-5">
                <label for="accountNumber" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" id="accountNumber" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="e.g. 0123456789" class="w-full px-4 py-3 text-lg border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder-gray-400" required>
            </div>

            <!-- Auto-resolution Mock -->
            <div class="mb-6 h-12 flex items-center">
                <template x-if="isLoading">
                    <div class="flex items-center text-blue-600 text-sm">
                        <i class="fas fa-circle-notch fa-spin mr-2"></i> Verifying account...
                    </div>
                </template>
                <template x-if="!isLoading && resolvedName">
                    <div class="flex items-center text-green-700 bg-green-50 px-3 py-2 rounded-md w-full border border-green-200">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span class="font-medium text-sm truncate" x-text="resolvedName"></span>
                    </div>
                </template>
            </div>

            <!-- Disclaimer -->
            <div class="mb-8 bg-blue-50 p-4 rounded-lg border border-blue-100 flex items-start">
                <i class="fas fa-shield-alt text-blue-500 mt-1 mr-3"></i>
                <p class="text-xs text-blue-800 leading-relaxed">
                    For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.
                </p>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition-colors flex items-center justify-center text-lg" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}">
                <span>Connect Bank Account</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </form>

        <!-- Optional Verification link -->
        <div class="mt-6 text-center">
            <a href="#" class="text-sm text-gray-500 hover:text-gray-800 underline">Add BVN/NIN for instant verification</a>
        </div>
    </div>
</div>

<script>
function onboardingData() {
    return {
        bank: '',
        accountNumber: '',
        resolvedName: '',
        isLoading: false,

        checkAccount() {
            // Only digits
            this.accountNumber = this.accountNumber.replace(/\D/g,'');

            this.resolvedName = '';

            if (this.accountNumber.length === 10 && this.bank) {
                this.isLoading = true;

                // Mock API call to resolve bank
                setTimeout(() => {
                    this.resolvedName = 'CHINONSO EMMANUEL OKAFOR';
                    this.isLoading = false;
                }, 800);
            }
        },

        connectBank() {
            if (this.resolvedName) {
                // Simulate connecting and redirecting to dashboard
                window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
            }
        }
    }
}
</script>
@endsection
