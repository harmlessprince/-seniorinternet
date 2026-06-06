@extends('shopsynch.layouts.app')

@section('content')
<div class="p-6 bg-white flex-grow flex flex-col justify-center items-center h-full" x-data="onboardingData()">
    <div class="w-full text-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-600">Let's set up where you'll receive your money.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" class="w-full max-w-sm" x-transition.opacity>
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Add Bank Account</h2>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
                <select x-model="bank" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg bg-gray-50">
                    <option value="">Select a bank...</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="Opay">Opay</option>
                    <option value="Moniepoint">Moniepoint</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
                <input type="text" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="0123456789" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg bg-gray-50 tracking-widest">
            </div>

            <!-- Auto-resolved name section -->
            <div x-show="resolvedName" x-transition class="mb-6 p-4 bg-green-50 rounded-lg border border-green-200">
                <p class="text-xs text-green-600 font-semibold uppercase tracking-wider mb-1">Account Found</p>
                <p class="text-lg font-bold text-green-900" x-text="resolvedName"></p>
                <p class="text-xs text-gray-500 mt-2">For compliance and security, your payouts will be matched and sent precisely to <span x-text="resolvedName" class="font-bold"></span>.</p>
            </div>

            <button @click="nextStep()" :disabled="!resolvedName" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg shadow-md disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" class="w-full max-w-sm" style="display: none;" x-transition.opacity>
         <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Quick Verification</h2>
            <p class="text-sm text-gray-600 mb-6">To ensure you are the owner of <span class="font-bold" x-text="resolvedName"></span>, please provide your BVN or NIN.</p>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN</label>
                <input type="text" x-model="verificationId" placeholder="11 digits" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg bg-gray-50 tracking-widest">
            </div>

            <button @click="finishOnboarding()" :disabled="verificationId.length < 11" class="w-full py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold text-lg shadow-md disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                Verify & Continue
            </button>
            <button @click="step = 1" class="w-full mt-4 py-3 text-gray-500 hover:text-gray-800 font-semibold">
                Back
            </button>
        </div>
    </div>
</div>

<script>
    function onboardingData() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: '',
            verificationId: '',

            checkAccount() {
                this.accountNumber = this.accountNumber.replace(/[^0-9]/g, '');
                if (this.accountNumber.length === 10 && this.bank !== '') {
                    // Mock API call to resolve bank
                    setTimeout(() => {
                        this.resolvedName = "JANE DOE OLUWAKEMI";
                    }, 500);
                } else {
                    this.resolvedName = '';
                }
            },

            nextStep() {
                if (this.resolvedName) {
                    this.step = 2;
                }
            },

            finishOnboarding() {
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }
    }
</script>
@endsection