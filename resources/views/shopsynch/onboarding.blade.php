@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Connect Bank')

@section('header')
<header class="p-6 pb-2 text-center">
    <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
    <p class="text-sm text-gray-500 mt-2">Connect your bank to receive your money.</p>
</header>
@endsection

@section('content')
<div class="px-6 py-4 flex-1 flex flex-col" x-data="onboardingForm()">
    <form @submit.prevent="submitForm" class="flex flex-col flex-1">

        <!-- Bank Name Dropdown -->
        <div class="mb-5">
            <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select id="bank_name" x-model="bank" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 appearance-none">
                    <option value="" disabled selected>Select Bank</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <i class="fa-solid fa-chevron-down text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Account Number Input -->
        <div class="mb-5">
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account_number" x-model="accountNumber" @input="resolveAccount" placeholder="e.g. 0123456789" maxlength="10" inputmode="numeric" pattern="[0-9]*" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-lg rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all">
        </div>

        <!-- Auto-Resolution Label -->
        <div class="mb-6 h-12">
            <template x-if="isResolving">
                <div class="flex items-center text-blue-600 text-sm font-medium animate-pulse">
                    <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Resolving account...
                </div>
            </template>
            <template x-if="resolvedName">
                <div class="p-3 bg-green-50 border border-green-200 rounded-lg flex items-start">
                    <i class="fa-solid fa-circle-check text-green-600 mt-0.5 mr-2"></i>
                    <div>
                        <p class="text-sm font-semibold text-green-800" x-text="resolvedName"></p>
                        <p class="text-xs text-green-600 mt-1">For compliance, payouts will be sent to this name.</p>
                    </div>
                </div>
            </template>
            <template x-if="accountNumber.length === 10 && !isResolving && !resolvedName && bank">
                <div class="flex items-center text-red-600 text-sm font-medium">
                    <i class="fa-solid fa-circle-xmark mr-2"></i> Could not resolve account
                </div>
            </template>
        </div>

        <div class="mt-auto pb-8 pt-4">
            <button type="submit"
                :disabled="!isValid"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-xl text-lg px-5 py-4 text-center disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-md flex items-center justify-center">
                <template x-if="isSubmitting">
                    <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                </template>
                <span x-text="isSubmitting ? 'Connecting...' : 'Connect Bank Account'"></span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingForm', () => ({
            bank: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            isSubmitting: false,

            get isValid() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            resolveAccount() {
                // Only allow numbers
                this.accountNumber = this.accountNumber.replace(/[^0-9]/g, '');

                this.resolvedName = '';

                if (this.accountNumber.length === 10 && this.bank) {
                    this.isResolving = true;
                    // Mock API call to Paystack Bank Resolution
                    setTimeout(() => {
                        this.isResolving = false;
                        // Mock success
                        this.resolvedName = 'CHUKWUEMEKA JOHN DOE';
                    }, 1500);
                }
            },

            submitForm() {
                if (!this.isValid) return;

                this.isSubmitting = true;
                // Mock API call to save and create subaccount
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1000);
            }
        }))
    })
</script>
@endsection
