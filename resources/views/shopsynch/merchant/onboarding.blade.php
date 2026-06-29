@extends('shopsynch.layout')

@section('content')
<div x-data="onboardingFlow()" class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
        <p class="text-gray-600 mt-2 text-sm">Tell us where to send your money when you make a sale.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select x-model="bankName" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                    <option value="">Select a bank</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Moniepoint">Moniepoint</option>
                    <option value="Opay">Opay</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="10-digit account number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg font-mono tracking-widest">
            </div>

            <!-- Auto-resolution placeholder -->
            <div x-show="isResolving" class="flex items-center text-gray-500 text-sm">
                <i class="fa-solid fa-spinner fa-spin mr-2"></i> Verifying account...
            </div>
            <div x-show="resolvedName" class="p-3 bg-green-50 border border-green-200 rounded-lg flex items-center text-green-800">
                <i class="fa-solid fa-check-circle mr-2 text-green-500"></i>
                <span class="font-medium" x-text="resolvedName"></span>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg text-sm text-blue-800 flex items-start">
                <i class="fa-solid fa-shield-halved mt-0.5 mr-2"></i>
                <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.</p>
            </div>

            <button @click="nextStep" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-black text-white font-bold py-4 rounded-lg text-lg hover:bg-gray-800 transition-colors mt-6">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
        <div class="space-y-5">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Final Verification</h2>
            <p class="text-gray-600 text-sm mb-4">Please provide your BVN or NIN to instantly verify the account holder matches your merchant name.</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but Recommended)</label>
                <input type="text" x-model="verificationId" placeholder="Enter 11-digit BVN/NIN" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg font-mono">
            </div>

            <div class="flex flex-col gap-3 mt-8">
                <button @click="finish" class="w-full bg-black text-white font-bold py-4 rounded-lg text-lg hover:bg-gray-800 transition-colors">
                    Complete Setup
                </button>
                <button @click="finish" class="w-full bg-gray-100 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-200 transition-colors">
                    Skip for now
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
        isResolving: false,
        resolvedName: '',
        verificationId: '',

        checkAccount() {
            this.accountNumber = this.accountNumber.replace(/\D/g, ''); // Allow only numbers

            if (this.accountNumber.length === 10 && this.bankName) {
                this.isResolving = true;
                this.resolvedName = '';

                // Simulate API call for bank resolution
                setTimeout(() => {
                    this.isResolving = false;
                    this.resolvedName = 'CHUKWUEMEKA JOHN DOE';
                }, 1200);
            } else {
                this.isResolving = false;
                this.resolvedName = '';
            }
        },

        nextStep() {
            if (this.resolvedName) {
                this.step = 2;
            }
        },

        finish() {
            // Redirect to dashboard
            window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
        }
    }
}
</script>
@endsection
