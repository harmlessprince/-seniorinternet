@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboardingFlow()" class="p-6 h-full flex flex-col justify-center">

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-lg">Let's set up where to send your money.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6">

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
            <select x-model="bank" class="w-full border-gray-300 rounded-xl p-4 text-lg focus:ring-primary focus:border-primary bg-gray-50 mb-4 border">
                <option value="">Choose a bank...</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
            </select>

            <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
            <input type="text" x-model="accountNumber" @input="checkAccount" placeholder="10-digit account number" maxlength="10" class="w-full border-gray-300 rounded-xl p-4 text-lg focus:ring-primary focus:border-primary bg-gray-50 border tracking-widest">

            <!-- Auto-resolution loader / result -->
            <div class="mt-3 h-8 flex items-center">
                <template x-if="isResolving">
                    <span class="text-sm text-gray-500 flex items-center"><svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Resolving account...</span>
                </template>
                <template x-if="resolvedName">
                    <span class="text-sm font-medium text-primary flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span x-text="resolvedName"></span>
                    </span>
                </template>
            </div>
        </div>

        <p class="text-xs text-gray-500 text-center px-4 leading-relaxed">
            For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
        </p>

        <button @click="nextStep()" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition:enter="transition ease-out duration-300 delay-100" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" style="display: none;" class="space-y-6">

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-2">Verify Identity</h3>
            <p class="text-sm text-gray-500 mb-6">To protect your account, please provide your BVN or NIN to match the connected bank account.</p>

            <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN</label>
            <input type="text" x-model="bvn" placeholder="11-digit number" maxlength="11" class="w-full border-gray-300 rounded-xl p-4 text-lg focus:ring-primary focus:border-primary bg-gray-50 border tracking-widest mb-4">
        </div>

        <div class="flex gap-4">
            <button @click="step = 1" class="w-1/3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 rounded-xl transition duration-200">
                Back
            </button>
            <a href="{{ route('shopsynch.dashboard') }}" class="w-2/3 block text-center bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg">
                Finish Setup
            </a>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('shopsynch.dashboard') }}" class="text-sm text-gray-400 hover:text-gray-600 underline">Skip for now</a>
        </div>
    </div>

</div>

<script>
    function onboardingFlow() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            isResolving: false,
            resolvedName: '',
            bvn: '',
            checkAccount() {
                this.resolvedName = '';
                if (this.accountNumber.length === 10 && this.bank !== '') {
                    this.isResolving = true;
                    // Mock API call delay
                    setTimeout(() => {
                        this.isResolving = false;
                        this.resolvedName = "John Doe Enterprises"; // Mocked name
                    }, 1200);
                } else {
                    this.isResolving = false;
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
