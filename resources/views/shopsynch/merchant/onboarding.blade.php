@extends('shopsynch.layout')

@section('content')
<div x-data="onboarding()" class="flex-grow flex flex-col p-6">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-800">Setup Payouts</h1>
        <p class="text-gray-500 text-sm mt-2">Where should we send your money?</p>
    </div>

    <!-- Screen 1: Bank Details -->
    <div x-show="step === 1" x-transition class="flex-grow flex flex-col">
        <div class="space-y-4 flex-grow">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <option value="">Select Bank</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="0123456789" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div x-show="resolvedName" class="p-3 bg-green-50 border border-green-200 rounded-lg flex items-center space-x-3 transition-all">
                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                <span class="font-medium text-green-800" x-text="resolvedName"></span>
            </div>

            <div class="p-3 bg-blue-50 text-blue-800 text-xs rounded-lg mt-4 flex items-start space-x-2">
                <i class="fa-solid fa-shield-halved mt-0.5"></i>
                <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
            </div>
        </div>

        <button @click="nextStep()" :disabled="!resolvedName || isLoading" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl mt-6 disabled:opacity-50 disabled:cursor-not-allowed flex justify-center items-center">
            <span x-show="!isLoading">Connect Bank Account</span>
            <i x-show="isLoading" class="fa-solid fa-spinner fa-spin"></i>
        </button>
    </div>

    <!-- Screen 2: Verification -->
    <div x-show="step === 2" x-transition style="display: none;" class="flex-grow flex flex-col">
        <div class="space-y-4 flex-grow">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Almost done!</h2>
                <p class="text-sm text-gray-500">Please verify your identity to secure your account.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional but Recommended)</label>
                <input type="text" x-model="bvn" placeholder="Enter your 11-digit BVN or NIN" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
        </div>

        <div class="space-y-3 mt-6">
            <button @click="finish()" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center">
                <span>Complete Setup</span>
            </button>
            <button @click="finish()" class="w-full bg-gray-100 text-gray-700 font-semibold py-3 rounded-xl">
                Skip for now
            </button>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboarding', () => ({
            step: 1,
            accountNumber: '',
            resolvedName: '',
            isLoading: false,
            bvn: '',

            checkAccount() {
                // Mock API call to resolve account name
                if (this.accountNumber.length === 10) {
                    this.resolvedName = 'JULES NIGERIA ENTERPRISES';
                } else {
                    this.resolvedName = '';
                }
            },

            nextStep() {
                this.isLoading = true;
                setTimeout(() => {
                    this.isLoading = false;
                    this.step = 2;
                }, 1000); // Simulate API call
            },

            finish() {
                window.location.href = '{{ route('shopsynch.dashboard') }}';
            }
        }))
    })
</script>
@endsection