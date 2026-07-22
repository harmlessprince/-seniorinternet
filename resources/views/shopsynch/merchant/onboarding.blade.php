@extends('shopsynch.layout')

@section('title', 'Onboarding')

@section('content')
<div class="p-6 flex flex-col h-full" x-data="onboardingData()">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Get Paid Fast</h1>
        <p class="text-gray-600">Connect your bank account to start receiving money from your order links.</p>
    </div>

    <form class="flex-grow space-y-6" @submit.prevent="submitForm">
        <!-- Bank Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select x-model="bank" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border appearance-none bg-white">
                    <option value="" disabled>Select your bank</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="Opay">Opay</option>
                    <option value="Moniepoint">Moniepoint</option>
                    <option value="Zenith Bank">Zenith Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <i class="fas fa-chevron-down text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Account Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="e.g. 0123456789" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-white">

            <!-- Auto Resolution Feedback -->
            <div x-show="resolving" class="mt-2 text-sm text-gray-500 flex items-center">
                <i class="fas fa-spinner fa-spin mr-2"></i> Resolving account...
            </div>
            <div x-show="accountName" class="mt-2 p-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800 font-medium flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-2"></i> <span x-text="accountName"></span>
            </div>
            <div x-show="resolveError" class="mt-2 p-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800 flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-2"></i> Could not resolve account.
            </div>
        </div>

        <!-- Optional KYC -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN / NIN (Optional for verification)</label>
            <input type="text" x-model="kyc" placeholder="Enter your 11-digit BVN or NIN" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-white">
            <p class="mt-1 text-xs text-gray-500">Helps increase your daily transaction limits.</p>
        </div>

        <!-- Disclaimer -->
        <div class="bg-gray-100 p-4 rounded-lg text-xs text-gray-600 mt-6">
            <p><i class="fas fa-shield-alt mr-1 text-gray-500"></i> For compliance and security, your payouts will be matched and sent precisely to <strong x-text="accountName || 'your resolved account'"></strong>.</p>
        </div>

        <!-- Submit Button -->
        <div class="pt-6">
            <button type="submit" :disabled="!accountName || !bank" :class="(!accountName || !bank) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary_dark'" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                <span x-show="!submitting">Connect Bank Account</span>
                <span x-show="submitting"><i class="fas fa-circle-notch fa-spin"></i></span>
            </button>
        </div>
    </form>
</div>

<script>
    function onboardingData() {
        return {
            bank: '',
            accountNumber: '',
            accountName: '',
            resolving: false,
            resolveError: false,
            kyc: '',
            submitting: false,

            resolveAccount() {
                this.accountName = '';
                this.resolveError = false;

                // Only resolve if we have a 10 digit account and a bank selected
                if (this.accountNumber.length === 10 && this.bank) {
                    this.resolving = true;

                    // Simulate API call to Paystack/Flutterwave for resolution
                    setTimeout(() => {
                        this.resolving = false;
                        // Mock logic: fail if ends in 9, otherwise succeed
                        if (this.accountNumber.endsWith('9')) {
                            this.resolveError = true;
                        } else {
                            this.accountName = 'CHINWE NWACHUKWU - ' + this.bank.toUpperCase();
                        }
                    }, 1000);
                }
            },

            submitForm() {
                if (!this.accountName || !this.bank) return;

                this.submitting = true;

                // Simulate saving data and redirecting to dashboard
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 800);
            }
        }
    }
</script>
@endsection
