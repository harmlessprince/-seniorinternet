@extends('shopsynch.layout')

@section('header')
    <h1 class="text-xl font-bold">Payout Setup</h1>
@endsection

@section('content')
<div x-data="onboardingForm()" class="p-4">
    <div class="mb-6">
        <h2 class="text-2xl font-bold mb-2">Where should we send your money?</h2>
        <p class="text-gray-600 text-sm">Add your bank account details to receive payouts automatically.</p>
    </div>

    <form @submit.prevent="submit" class="space-y-4">
        <!-- Bank Dropdown -->
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select id="bank" x-model="bank" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
                <option value="" disabled selected>Select a bank</option>
                <option value="gtb">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <!-- Account Number -->
        <div>
            <label for="account" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="10-digit account number" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg font-mono">
        </div>

        <!-- Resolved Name Display -->
        <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-start space-x-3">
            <i class="fas fa-check-circle text-green-500 mt-1"></i>
            <div>
                <p class="text-sm font-semibold text-green-800" x-text="resolvedName"></p>
                <p class="text-xs text-green-600 mt-1">Account verified.</p>
            </div>
        </div>

        <!-- KYC Verification (Optional) -->
        <div class="pt-4 border-t border-gray-200">
            <h3 class="text-md font-semibold mb-2">Identity Verification (Optional)</h3>
            <p class="text-xs text-gray-500 mb-3">Verify your identity to increase transaction limits.</p>
            <div>
                <label for="bvn" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" id="bvn" placeholder="Enter BVN or NIN" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
            </div>
        </div>

        <!-- KYC Disclaimer -->
        <div class="bg-blue-50 p-3 rounded-lg flex items-start space-x-2 mt-4">
            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
            <p class="text-xs text-blue-800 leading-snug">
                For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>
        </div>

        <!-- Submit Button -->
        <button type="submit" :disabled="!isValid" :class="isValid ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-300 cursor-not-allowed'" class="w-full mt-6 py-4 rounded-xl text-white font-bold text-lg shadow-sm transition-colors flex justify-center items-center">
            <span x-show="!isLoading">Connect Bank Account</span>
            <i x-show="isLoading" class="fas fa-spinner fa-spin"></i>
        </button>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingForm', () => ({
            bank: '',
            accountNumber: '',
            resolvedName: null,
            isLoading: false,

            get isValid() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== null;
            },

            checkAccount() {
                this.accountNumber = this.accountNumber.replace(/\D/g, ''); // Only digits
                if (this.accountNumber.length === 10 && this.bank !== '') {
                    // Simulate API call for bank resolution
                    setTimeout(() => {
                        this.resolvedName = "CHUKWUEMEKA ADEBOWALE";
                    }, 500);
                } else {
                    this.resolvedName = null;
                }
            },

            submit() {
                if (!this.isValid) return;
                this.isLoading = true;

                // Simulate form submission
                setTimeout(() => {
                    window.location.href = '/shopsynch/dashboard';
                }, 1000);
            }
        }))
    })
</script>
@endsection