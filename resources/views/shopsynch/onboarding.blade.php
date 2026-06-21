@extends('shopsynch.layout', ['hideNav' => true])

@section('title', 'Onboarding')

@section('content')
<div x-data="onboarding()" class="h-full flex flex-col p-6">
    <div class="mt-8 mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-sm">Let's get you set up to receive payments instantly.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity class="flex-1 flex flex-col">
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-shield-alt text-blue-500 mt-1"></i>
                <p class="text-xs text-blue-800 leading-relaxed">
                    <strong>Secure Payouts:</strong> For compliance and security, your payouts will be matched and sent precisely to the verified account name.
                </p>
            </div>
        </div>

        <div class="space-y-4 flex-1">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <div class="relative">
                    <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border appearance-none text-gray-700 font-medium text-lg">
                        <option value="">Select your bank...</option>
                        <option value="gtb">GTBank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                        <option value="zenith">Zenith Bank</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="tel" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 font-bold text-xl tracking-wider placeholder-gray-300">
            </div>

            <!-- Auto-resolution result -->
            <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-center gap-3">
                <div class="bg-green-100 rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-green-600"></i>
                </div>
                <div>
                    <p class="text-xs text-green-700 font-medium uppercase tracking-wide">Account Name Match</p>
                    <p class="text-sm font-bold text-gray-900" x-text="resolvedName"></p>
                </div>
            </div>
        </div>

        <button @click="nextStep" :disabled="!resolvedName" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 mt-6 disabled:opacity-50 disabled:cursor-not-allowed">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity x-cloak class="flex-1 flex flex-col">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4">
                <i class="fas fa-id-card text-2xl"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Quick Verification</h2>
            <p class="text-gray-500 text-sm px-4">To activate instant payouts, please verify your identity. This matches your account to prevent fraud.</p>
        </div>

        <div class="space-y-4 flex-1">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN <span class="text-gray-400 font-normal">(Optional but Recommended)</span></label>
                <input type="tel" x-model="bvn" placeholder="Enter 11 digit number" maxlength="11" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 font-bold text-lg tracking-wide placeholder-gray-300">
            </div>
        </div>

        <div class="space-y-3 mt-6">
            <button @click="finish" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-lg transition duration-200">
                Complete Setup
            </button>
            <button @click="finish" class="w-full bg-transparent text-gray-500 font-medium py-3 rounded-xl hover:bg-gray-50 transition duration-200">
                Skip for now
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('onboarding', () => ({
        step: 1,
        bank: '',
        accountNumber: '',
        resolvedName: '',
        bvn: '',

        resolveAccount() {
            // Mock API call to resolve account
            this.resolvedName = '';
            if (this.accountNumber.length === 10 && this.bank !== '') {
                // Simulate network delay
                setTimeout(() => {
                    this.resolvedName = 'JOHN DOE CHUKWUEMEKA';
                }, 500);
            }
        },

        nextStep() {
            if (this.resolvedName) {
                this.step = 2;
            }
        },

        finish() {
            // Redirect to dashboard
            window.location.href = "{{ route('shopsynch.dashboard') }}";
        }
    }))
})
</script>
@endsection
