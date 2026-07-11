@extends('shopsynch.layouts.app')

@section('title', 'Onboarding - ShopSynch')

@section('content')
<div class="flex-grow overflow-y-auto bg-white p-6" x-data="kycForm()">
    <!-- Header -->
    <div class="mb-8 text-center mt-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-sm">Where should we send your money? Let's connect your bank account.</p>
    </div>

    <!-- Form -->
    <div class="space-y-6">
        <!-- Bank Dropdown -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
            <div class="relative">
                <select x-model="bank" class="block w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    <option value="" disabled>Select your bank</option>
                    <option value="gtbank">Guaranty Trust Bank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="kuda">Kuda Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>

        <!-- Account Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
            <input x-model="accountNumber" @input="checkResolution" type="tel" maxlength="10" placeholder="e.g. 0123456789" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
        </div>

        <!-- Auto-Resolution State -->
        <div x-show="isResolving" class="flex items-center space-x-2 text-blue-600 bg-blue-50 p-3 rounded-lg" style="display: none;">
            <i class="fas fa-circle-notch fa-spin"></i>
            <span class="text-sm font-medium">Verifying account details...</span>
        </div>

        <div x-show="resolvedName" class="flex items-start space-x-3 text-green-700 bg-green-50 p-4 rounded-xl border border-green-200 shadow-sm" style="display: none;">
            <i class="fas fa-check-circle mt-0.5 text-green-500"></i>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-green-600 mb-1">Account Verified</p>
                <p class="text-sm font-bold" x-text="resolvedName"></p>
                <p class="text-xs text-green-600 mt-2 leading-relaxed">
                    <i class="fas fa-shield-alt mr-1"></i> For compliance and security, your payouts will be matched and sent precisely to this verified name.
                </p>
            </div>
        </div>

        <div x-show="error" class="flex items-center space-x-2 text-red-600 bg-red-50 p-3 rounded-lg border border-red-200" style="display: none;">
            <i class="fas fa-exclamation-circle"></i>
            <span class="text-sm" x-text="error"></span>
        </div>

    </div>

    <!-- Push to bottom -->
    <div class="mt-auto pt-10">
        <button
            @click="connectBank"
            :disabled="!isComplete || isSubmitting"
            :class="(!isComplete || isSubmitting) ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800 shadow-md'"
            class="w-full text-white font-bold py-4 px-4 rounded-xl transition duration-200 flex justify-center items-center">
            <span x-show="!isSubmitting">Connect Bank Account</span>
            <span x-show="isSubmitting" style="display: none;"><i class="fas fa-spinner fa-spin mr-2"></i> Connecting...</span>
        </button>
        <p class="text-center text-xs text-gray-400 mt-4">
            <i class="fas fa-lock mr-1"></i> Secured by ShopSynch & Paystack
        </p>
    </div>
</div>

<script>
    function kycForm() {
        return {
            bank: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            error: '',
            isSubmitting: false,

            get isComplete() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            checkResolution() {
                this.resolvedName = '';
                this.error = '';
                // Only resolve if 10 digits and bank selected
                if (this.accountNumber.length === 10) {
                    if (this.bank === '') {
                        this.error = 'Please select a bank first.';
                        return;
                    }
                    this.isResolving = true;
                    // Simulate API Call
                    setTimeout(() => {
                        this.isResolving = false;
                        if (this.accountNumber === '0000000000') {
                            this.error = 'Invalid account number.';
                        } else {
                            this.resolvedName = 'JOHN DOE BUSINESS ENTERPRISES';
                        }
                    }, 1500);
                }
            },

            connectBank() {
                if (this.isComplete) {
                    this.isSubmitting = true;
                    // Simulate Submission
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.dashboard') }}";
                    }, 1000);
                }
            }
        }
    }
</script>
@endsection