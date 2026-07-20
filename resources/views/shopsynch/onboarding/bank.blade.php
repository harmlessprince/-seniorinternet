@extends('shopsynch.layout')

@section('title', 'Setup Payouts - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto" x-data="payoutSetup()">
    <!-- Header -->
    <div class="mt-8 mb-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-sm text-gray-500">
            Tell us where to send your money. We need your bank details to process your orders.
        </p>
    </div>

    <!-- Form -->
    <div class="space-y-6 flex-grow">
        <!-- Bank Name Dropdown -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select x-model="bankCode" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border appearance-none bg-white">
                    <option value="" disabled>Select your bank</option>
                    <option value="044">Access Bank</option>
                    <option value="058">GTBank</option>
                    <option value="999992">Opay</option>
                    <option value="50515">Moniepoint</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                    <i class="fas fa-chevron-down text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Account Number Input -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" placeholder="10-digit account number" maxlength="10" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
        </div>

        <!-- Auto-Resolution Label -->
        <div x-show="accountNumber.length === 10" x-transition.opacity class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex items-start space-x-3">
            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
            <div>
                <p class="text-sm font-medium text-blue-900">
                    <span x-show="isResolving" class="flex items-center">
                        <i class="fas fa-spinner fa-spin mr-2"></i> Resolving account name...
                    </span>
                    <span x-show="!isResolving && resolvedName" x-text="resolvedName"></span>
                    <span x-show="!isResolving && !resolvedName" class="text-red-600">Could not resolve account</span>
                </p>
                <p class="text-xs text-blue-700 mt-1">
                    For compliance and security, your payouts will be matched and sent precisely to this account.
                </p>
            </div>
        </div>

        <!-- Optional Verification -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN <span class="text-gray-400 font-normal">(Optional)</span></label>
            <input type="text" placeholder="For faster verification" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
        </div>
    </div>

    <!-- Action Button -->
    <div class="mt-8 pb-8">
        <button
            @click="connectBank"
            :disabled="accountNumber.length !== 10 || isResolving || !resolvedName"
            :class="{'opacity-50 cursor-not-allowed': accountNumber.length !== 10 || isResolving || !resolvedName}"
            class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
            <span x-show="isConnecting"><i class="fas fa-spinner fa-spin mr-2"></i></span>
            Connect Bank Account
        </button>
    </div>
</div>

<script>
    function payoutSetup() {
        return {
            bankCode: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            isConnecting: false,

            resolveAccount() {
                if (this.accountNumber.length === 10) {
                    this.isResolving = true;
                    // Simulate API call to resolve account
                    setTimeout(() => {
                        this.isResolving = false;
                        if (this.bankCode) {
                            this.resolvedName = "CHUKWUEMEKA OBI";
                        } else {
                            this.resolvedName = '';
                        }
                    }, 1000);
                } else {
                    this.resolvedName = '';
                }
            },

            connectBank() {
                this.isConnecting = true;
                setTimeout(() => {
                    this.isConnecting = false;
                    window.location.href = '/shopsynch/dashboard';
                }, 800);
            }
        }
    }
</script>
@endsection