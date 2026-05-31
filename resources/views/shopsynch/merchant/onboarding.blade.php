@extends('shopsynch.layouts.app')

@section('content')
<div class="p-6 pt-10" x-data="onboardingForm()">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Your Bank</h1>
        <p class="text-gray-500 text-sm">Where should we send your money? Let's set up your payouts.</p>
    </div>

    <!-- Form -->
    <form @submit.prevent="connectBank" class="space-y-6">

        <!-- Bank Dropdown -->
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
            <select id="bank" x-model="selectedBank" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500 bg-white">
                <option value="" disabled>Choose a bank...</option>
                <option value="gtb">Guaranty Trust Bank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="zenith">Zenith Bank</option>
                <option value="uba">UBA</option>
            </select>
        </div>

        <!-- Account Number -->
        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input
                type="text"
                id="account_number"
                x-model="accountNumber"
                @input="resolveAccount"
                maxlength="10"
                placeholder="0123456789"
                class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500"
            >
            <p x-show="accountNumber.length > 0 && accountNumber.length < 10" class="text-xs text-gray-500 mt-1">Enter 10 digits</p>
        </div>

        <!-- Auto-resolved Account Name -->
        <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="text-xs text-green-800 font-medium uppercase tracking-wide">Account Matched</p>
                <p class="text-sm font-semibold text-green-900" x-text="resolvedName"></p>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="isResolving" class="flex items-center gap-2 text-blue-600 text-sm p-2">
            <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Verifying account...</span>
        </div>

        <!-- Optional KYC (BVN/NIN) -->
        <div class="border-t pt-6 mt-6">
            <label for="bvn" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but recommended)</label>
            <input
                type="text"
                id="bvn"
                placeholder="Enter 11-digit BVN/NIN for faster verification"
                class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500"
            >
            <p class="text-xs text-gray-500 mt-2">
                <span class="font-semibold text-gray-700">Disclaimer:</span> For compliance and security, your payouts will be matched and sent precisely to <span x-show="!resolvedName" class="italic">[Resolved Account Name]</span><span x-show="resolvedName" x-text="resolvedName" class="font-semibold text-gray-900"></span>.
            </p>
        </div>

        <!-- Action Button -->
        <button
            type="submit"
            :disabled="!resolvedName || isResolving"
            class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg mt-8 disabled:opacity-50 disabled:cursor-not-allowed transition-all active:scale-95"
        >
            Connect Bank Account
        </button>
    </form>
</div>

<script>
    function onboardingForm() {
        return {
            selectedBank: '',
            accountNumber: '',
            resolvedName: null,
            isResolving: false,

            resolveAccount() {
                // Only resolve if we have 10 digits and a bank is selected
                if (this.accountNumber.length === 10 && this.selectedBank) {
                    this.isResolving = true;
                    this.resolvedName = null;

                    // Simulate API Call delay
                    setTimeout(() => {
                        this.isResolving = false;
                        // Mock resolved name
                        this.resolvedName = "ADEWALE CHUKWUMA MUSA";
                    }, 1200);
                } else {
                    this.resolvedName = null;
                    this.isResolving = false;
                }
            },

            connectBank() {
                if(this.resolvedName) {
                    // Navigate to dashboard
                    window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                }
            }
        }
    }
</script>
@endsection