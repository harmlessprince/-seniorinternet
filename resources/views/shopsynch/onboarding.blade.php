@extends('shopsynch.layout')

@section('content')
<div x-data="onboardingForm()" class="p-6 flex flex-col h-full">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Bank Account</h1>
        <p class="text-gray-500 text-sm">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" class="flex-1">
        <form @submit.prevent="verifyAccount" class="space-y-5">
            <div>
                <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select id="bank" x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                    <option value="">Select your bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div>
                <label for="account" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" id="account" x-model="accountNumber" @input="resolveAccount" placeholder="10-digit account number" maxlength="10" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Auto-resolution result -->
            <div x-show="resolvedName" x-transition class="p-4 bg-green-50 rounded-lg border border-green-100 flex items-center space-x-3 mt-4">
                <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-medium text-green-800 text-sm" x-text="resolvedName"></span>
            </div>

            <p class="text-xs text-gray-500 mt-4 leading-relaxed bg-gray-100 p-3 rounded-md">
                <span class="font-semibold block mb-1">KYC Disclaimer:</span>
                For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.
            </p>

            <div class="mt-8">
                <button type="submit" :disabled="!resolvedName" class="w-full bg-blue-600 text-white font-semibold py-4 rounded-xl shadow-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-lg">
                    Continue
                </button>
            </div>
        </form>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" class="flex-1" style="display: none;">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-2">Final Verification</h2>
            <p class="text-sm text-gray-600">Please provide your BVN or NIN to confirm your identity matches the account holder.</p>
        </div>

        <form @submit.prevent="completeOnboarding" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ID Type</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="border rounded-lg p-3 flex items-center justify-center cursor-pointer" :class="idType === 'bvn' ? 'border-blue-500 bg-blue-50 text-blue-700 font-medium' : 'border-gray-200 bg-white'">
                        <input type="radio" x-model="idType" value="bvn" class="sr-only">
                        BVN
                    </label>
                    <label class="border rounded-lg p-3 flex items-center justify-center cursor-pointer" :class="idType === 'nin' ? 'border-blue-500 bg-blue-50 text-blue-700 font-medium' : 'border-gray-200 bg-white'">
                        <input type="radio" x-model="idType" value="nin" class="sr-only">
                        NIN
                    </label>
                </div>
            </div>

            <div>
                <label for="idNumber" class="block text-sm font-medium text-gray-700 mb-1" x-text="idType.toUpperCase() + ' Number'"></label>
                <input type="text" id="idNumber" x-model="idNumber" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500" placeholder="Enter ID number">
            </div>

            <div class="mt-8 flex space-x-3">
                <button type="button" @click="step = 1" class="px-4 py-4 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50">
                    Back
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white font-semibold py-4 rounded-xl shadow-md hover:bg-blue-700 text-lg">
                    Complete Setup
                </button>
            </div>

            <button type="button" @click="completeOnboarding" class="w-full mt-4 text-gray-500 text-sm py-2 underline hover:text-gray-700">
                Skip for now (Not recommended)
            </button>
        </form>
    </div>
</div>

<script>
    function onboardingForm() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: '',
            idType: 'bvn',
            idNumber: '',

            resolveAccount() {
                // Mock resolving account after 10 digits
                this.resolvedName = '';
                if (this.accountNumber.length === 10 && this.bank) {
                    // Simulate API call
                    setTimeout(() => {
                        this.resolvedName = 'JANE DOE CHINWE';
                    }, 500);
                }
            },

            verifyAccount() {
                if (this.resolvedName) {
                    this.step = 2;
                }
            },

            completeOnboarding() {
                // Navigate to dashboard
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }
    }
</script>
@endsection
