@extends('shopsynch.layout', ['hideNav' => true])

@section('title', 'Setup Payouts - ShopSynch')

@section('content')
<div class="p-6" x-data="onboardingFlow()">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
        <p class="text-sm text-gray-500 mt-2">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity>
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select x-model="bankName" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                    <option value="">Select your bank</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="Opay">Opay</option>
                    <option value="Moniepoint">Moniepoint</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
            </div>

            <div x-show="resolvedName" x-cloak class="p-3 bg-green-50 rounded-lg border border-green-100 flex items-center space-x-3 mt-4">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-sm font-medium text-green-800" x-text="resolvedName"></span>
            </div>

            <p class="text-xs text-gray-500 mt-4 leading-relaxed">
                For compliance and security, your payouts will be matched and sent precisely to <span class="font-semibold" x-text="resolvedName || 'this account'"></span>.
            </p>

            <button @click="nextStep" :disabled="!resolvedName" class="w-full mt-6 bg-blue-600 text-white font-semibold py-3 rounded-xl shadow-sm hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-cloak x-transition.opacity>
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Verify Identity (Optional)</label>
                <p class="text-xs text-gray-500 mb-3">Provide your BVN or NIN to instantly verify the account holder matches your merchant name.</p>
                <input type="text" x-model="bvn" placeholder="Enter BVN or NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
            </div>

            <div class="flex flex-col space-y-3 mt-8">
                <a href="/shopsynch/dashboard" class="w-full bg-blue-600 text-center text-white font-semibold py-3 rounded-xl shadow-sm hover:bg-blue-700 transition-colors">
                    Complete Setup
                </a>
                <button @click="step = 1" class="w-full text-center text-gray-500 font-medium py-3 hover:text-gray-700 transition-colors">
                    Back
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function onboardingFlow() {
    return {
        step: 1,
        bankName: '',
        accountNumber: '',
        resolvedName: '',
        bvn: '',
        checkAccount() {
            // Mock bank resolution API
            if (this.accountNumber.length === 10 && this.bankName) {
                // Simulate network request
                setTimeout(() => {
                    this.resolvedName = 'JOHN DOE CHUKWU';
                }, 500);
            } else {
                this.resolvedName = '';
            }
        },
        nextStep() {
            if (this.resolvedName) {
                this.step = 2;
            }
        }
    }
}
</script>
@endsection
