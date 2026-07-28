@extends('shopsynch.layout')

@section('content')
<div x-data="onboardingFlow()" class="flex-grow overflow-y-auto pb-8 p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold mb-2">Setup Payouts</h1>
        <p class="text-gray-600 text-sm">Where should we send your money? Connect your bank account to start receiving payments instantly.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select x-model="bankName" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                    <option value="">Select a Bank...</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Moniepoint">Moniepoint</option>
                    <option value="Opay">Opay</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="e.g. 0123456789" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg tracking-widest">
            </div>

            <!-- Auto-resolution state -->
            <div x-show="isResolving" class="text-sm text-blue-600 flex items-center">
                <i class="fas fa-spinner fa-spin mr-2"></i> Resolving account name...
            </div>

            <div x-show="resolvedName" class="bg-green-50 border border-green-200 rounded-lg p-3 text-sm text-green-800 flex items-center" style="display: none;">
                <i class="fas fa-check-circle mr-2"></i>
                <span x-text="resolvedName" class="font-semibold"></span>
            </div>

            <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-xs mt-4">
                <i class="fas fa-shield-alt mr-1"></i> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </div>

            <button @click="step = 2" :disabled="!resolvedName" class="w-full bg-black text-white font-semibold py-4 rounded-lg mt-6 disabled:opacity-50 disabled:cursor-not-allowed transition">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: KYC Verification -->
    <div x-show="step === 2" x-transition style="display: none;">
        <div class="mb-4">
            <h2 class="text-xl font-bold mb-2">Verify Identity</h2>
            <p class="text-gray-600 text-sm">To ensure the account belongs to you, provide your BVN or NIN.</p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" x-model="kycId" placeholder="Enter 11-digit BVN or NIN" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
            </div>

            <button @click="finishSetup" :disabled="kycId.length < 11" class="w-full bg-black text-white font-semibold py-4 rounded-lg mt-6 disabled:opacity-50 disabled:cursor-not-allowed transition flex justify-center items-center">
                <span x-show="!isCompleting">Complete Setup</span>
                <i x-show="isCompleting" class="fas fa-spinner fa-spin" style="display: none;"></i>
            </button>

            <button @click="step = 1" class="w-full bg-gray-100 text-gray-800 font-semibold py-3 rounded-lg mt-2 transition">
                Back
            </button>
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
            kycId: '',
            isCompleting: false,

            resolveAccount() {
                // Reset states
                this.resolvedName = '';
                this.accountNumber = this.accountNumber.replace(/[^0-9]/g, ''); // Allow only numbers

                if (this.accountNumber.length === 10 && this.bankName !== '') {
                    this.isResolving = true;
                    // Simulate API Call delay
                    setTimeout(() => {
                        this.isResolving = false;
                        // Mock resolution based on random selection to look real
                        const mockNames = ['JOHN DOE', 'JANE CHINWE EZE', 'ADEBAYO OLUWASEUN', 'FATIMA MUSA'];
                        this.resolvedName = mockNames[Math.floor(Math.random() * mockNames.length)];
                    }, 1200);
                }
            },

            finishSetup() {
                this.isCompleting = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
