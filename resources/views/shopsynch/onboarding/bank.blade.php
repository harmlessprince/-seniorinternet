@extends('shopsynch.layout')

@section('title', 'Connect Bank Account')

@section('content')
<div class="p-6" x-data="bankDetails()">
    <!-- Header -->
    <div class="mb-8 mt-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Bank Account</h1>
        <p class="text-gray-600 text-sm">Where should we send your money? Connect your bank account to start receiving payouts instantly.</p>
    </div>

    <!-- Form -->
    <div class="space-y-6">
        <!-- Bank Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg appearance-none bg-white">
                <option value="" disabled selected>Select Bank</option>
                <option value="gtbank">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="kuda">Kuda Bank</option>
            </select>
        </div>

        <!-- Account Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input
                type="text"
                x-model="accountNumber"
                @input="checkAccountNumber"
                maxlength="10"
                placeholder="0123456789"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg"
                pattern="\d*"
            >
        </div>

        <!-- Auto-Resolution Result -->
        <div x-show="isResolving" class="text-sm text-blue-600 flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            Resolving account...
        </div>

        <div x-show="resolvedName" x-transition.opacity class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-sm text-green-800 font-medium flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span x-text="resolvedName"></span>
            </p>
        </div>

        <!-- KYC Disclaimer -->
        <div x-show="resolvedName" class="text-xs text-gray-500 bg-gray-50 p-3 rounded-lg mt-4 border border-gray-100">
            <strong>Security Notice:</strong> For compliance and security, your payouts will be matched and sent precisely to <span x-text="resolvedName" class="font-semibold text-gray-700"></span>.
        </div>

    </div>

    <!-- Action Button fixed to bottom for mobile -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100">
        <a href="{{ route('shopsynch.onboarding.verify') }}" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors" :class="{ 'opacity-50 cursor-not-allowed': !resolvedName }">
            Connect Bank Account
        </a>
    </div>
</div>

<script>
    function bankDetails() {
        return {
            accountNumber: '',
            isResolving: false,
            resolvedName: null,

            checkAccountNumber() {
                // Strip non-digits
                this.accountNumber = this.accountNumber.replace(/\D/g, '');

                this.resolvedName = null;

                if (this.accountNumber.length === 10) {
                    this.isResolving = true;
                    // Mock API call delay
                    setTimeout(() => {
                        this.isResolving = false;
                        // Mock resolved name based on the input to simulate success
                        this.resolvedName = "CHUKWUDI JOHN DOE";
                    }, 1000);
                } else {
                    this.isResolving = false;
                }
            }
        }
    }
</script>
@endsection
