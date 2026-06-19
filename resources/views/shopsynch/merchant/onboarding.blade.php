@extends('shopsynch.layouts.app')

@section('title', 'Onboarding')

@section('content')
<div x-data="onboarding()" class="p-6">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-800">Setup Payouts</h1>
        <p class="text-gray-500 mt-2">Where should we send your money?</p>
    </div>

    <form @submit.prevent="submit" class="space-y-6">
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select id="bank" x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-lg">
                <option value="" disabled>Select your bank</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
                <option value="Zenith Bank">Zenith Bank</option>
            </select>
        </div>

        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account_number" x-model="accountNumber" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-lg tracking-widest font-mono">
        </div>

        <!-- Auto-Resolution Label -->
        <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start space-x-3">
            <i class="fas fa-check-circle text-green-500 mt-1"></i>
            <div>
                <p class="text-sm font-medium text-green-800">Account Verified</p>
                <p class="text-lg font-bold text-green-900" x-text="resolvedName"></p>
                <p class="text-xs text-green-700 mt-1">For compliance and security, your payouts will be matched and sent precisely to <span class="font-bold" x-text="resolvedName"></span>.</p>
            </div>
        </div>

        <!-- Optional BVN/NIN Verification -->
        <div class="pt-4 border-t border-gray-200">
            <label for="bvn" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but Recommended)</label>
            <input type="text" id="bvn" placeholder="Enter 11-digit BVN/NIN" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500">
            <p class="text-xs text-gray-500 mt-2"><i class="fas fa-lock mr-1"></i> Instantly verify your account to prevent payout holds.</p>
        </div>

        <div class="pt-6">
            <button type="submit" :disabled="!isReady" :class="{'opacity-50 cursor-not-allowed': !isReady}" class="w-full bg-blue-600 text-white font-bold rounded-xl py-4 shadow-md hover:bg-blue-700 transition duration-200 text-lg">
                Connect Bank Account
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboarding', () => ({
            bank: '',
            accountNumber: '',
            resolvedName: '',

            get isReady() {
                return this.bank !== '' && this.accountNumber.length === 10;
            },

            init() {
                this.$watch('accountNumber', value => {
                    // Simulate API call for bank resolution
                    if (value.length === 10) {
                        this.resolveAccount();
                    } else {
                        this.resolvedName = '';
                    }
                });
            },

            resolveAccount() {
                // Mock API delay and response
                setTimeout(() => {
                    this.resolvedName = "JOHN DOE MERCHANDISE";
                }, 500);
            },

            submit() {
                if (this.isReady) {
                    window.location.href = '/shopsynch/dashboard';
                }
            }
        }))
    })
</script>
@endpush
