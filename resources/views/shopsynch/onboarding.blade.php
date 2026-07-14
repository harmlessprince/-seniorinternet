@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboarding()" class="flex-grow flex flex-col p-6 overflow-y-auto">
    <!-- Header -->
    <div class="text-center mb-8 pt-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Set Up Payouts</h1>
        <p class="text-gray-500 text-sm">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity class="flex flex-col space-y-6 flex-grow">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border bg-white text-lg">
                    <option value="">Select a Bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border text-lg tracking-widest font-mono">
            </div>

            <!-- Auto-resolution result -->
            <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-4 mt-2">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800" x-text="resolvedName"></p>
                    </div>
                </div>
            </div>

            <div x-show="isResolving" class="text-sm text-gray-500 flex items-center mt-2">
                <i class="fas fa-spinner fa-spin mr-2"></i> Resolving account name...
            </div>
        </div>

        <div class="bg-blue-50 rounded-lg p-4 mt-auto border border-blue-100">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-shield-alt text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-blue-700 text-left">
                        For compliance and security, your payouts will be matched and sent precisely to <span class="font-bold" x-text="resolvedName || 'the resolved account name'"></span>.
                    </p>
                </div>
            </div>
        </div>

        <button @click="nextStep" :disabled="!isReadyForNext" :class="{'opacity-50 cursor-not-allowed': !isReadyForNext}" class="w-full bg-black text-white font-bold py-4 px-4 rounded-xl shadow-lg mt-4 text-lg">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: KYC Verification -->
    <div x-show="step === 2" x-transition.opacity class="flex flex-col space-y-6 flex-grow" style="display: none;">
        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 mb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Verify Identity</h3>
            <p class="text-sm text-gray-600 mb-4">To ensure you can receive your money, we need to quickly verify your identity.</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" x-model="kycId" placeholder="Enter BVN or NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border text-lg">
            </div>
        </div>

        <div class="mt-auto space-y-3">
            <button @click="complete" class="w-full bg-black text-white font-bold py-4 px-4 rounded-xl shadow-lg text-lg flex justify-center items-center">
                <span x-show="!isCompleting">Complete Setup</span>
                <i x-show="isCompleting" class="fas fa-circle-notch fa-spin"></i>
            </button>
            <button @click="step = 1" class="w-full bg-white text-gray-700 font-medium py-3 px-4 rounded-xl border border-gray-300">
                Back
            </button>
        </div>
    </div>
</div>

<script>
    function onboarding() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            kycId: '',
            isCompleting: false,

            get isReadyForNext() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            checkAccount() {
                this.accountNumber = this.accountNumber.replace(/[^0-9]/g, '');

                if (this.accountNumber.length === 10 && this.bank !== '') {
                    this.isResolving = true;
                    this.resolvedName = '';

                    // Simulate API call
                    setTimeout(() => {
                        this.isResolving = false;
                        this.resolvedName = "CHUKWUEMEKA CHIDERA O.";
                    }, 1500);
                } else {
                    this.resolvedName = '';
                }
            },

            nextStep() {
                if (this.isReadyForNext) {
                    this.step = 2;
                }
            },

            complete() {
                this.isCompleting = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1000);
            }
        }
    }
</script>
@endsection
