@extends('shopsynch.layout')

@section('title', 'Onboarding')

@section('content')
<div class="flex-grow flex flex-col justify-center px-6 py-12" x-data="onboardingFlow()">

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-building-columns text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Connect Your Bank</h1>
        <p class="text-gray-500 text-sm">Let's set up where we should send your money.</p>
    </div>

    <!-- Form -->
    <div class="space-y-6">
        <!-- Bank Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bankName" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-lg">
                <option value="" disabled>Select your bank</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
            </select>
        </div>

        <!-- Account Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="e.g. 0123456789" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-lg font-mono tracking-widest">
        </div>

        <!-- Auto-Resolution Feedback -->
        <div x-show="isResolving" class="text-center py-2 text-gray-500" x-transition>
            <i class="fa-solid fa-spinner fa-spin mr-2"></i> Verifying account...
        </div>

        <div x-show="resolvedName" class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center space-x-3" x-transition>
            <div class="bg-green-500 text-white rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-check"></i>
            </div>
            <div>
                <p class="text-xs text-green-700 font-semibold uppercase tracking-wider">Account Found</p>
                <p class="text-gray-800 font-bold" x-text="resolvedName"></p>
            </div>
        </div>

        <!-- KYC Disclaimer -->
        <div class="bg-blue-50 p-4 rounded-xl flex items-start space-x-3">
            <i class="fa-solid fa-shield-halved text-blue-500 mt-1"></i>
            <p class="text-xs text-blue-800 leading-relaxed">
                <strong>KYC Security:</strong> For compliance and security, your payouts will be matched and sent precisely to <span x-text="resolvedName || 'the resolved account name'" class="font-bold"></span>.
            </p>
        </div>

        <!-- Action Button -->
        <button
            @click="connectBank"
            :disabled="!resolvedName || isConnecting"
            :class="{'opacity-50 cursor-not-allowed': !resolvedName || isConnecting, 'hover:bg-blue-700': resolvedName && !isConnecting}"
            class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-xl shadow-lg transition duration-200 flex items-center justify-center">

            <template x-if="!isConnecting">
                <span>Connect Bank Account</span>
            </template>
            <template x-if="isConnecting">
                <span>
                    <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Connecting...
                </span>
            </template>
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingFlow', () => ({
            bankName: '',
            accountNumber: '',
            isResolving: false,
            resolvedName: '',
            isConnecting: false,

            resolveAccount() {
                this.resolvedName = '';
                // Only resolve if 10 digits
                if (this.accountNumber.length === 10 && this.bankName) {
                    this.isResolving = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.isResolving = false;
                        this.resolvedName = "JULES O. MERCHANT"; // Simulated result
                    }, 1200);
                }
            },

            connectBank() {
                this.isConnecting = true;
                // Simulate saving & redirect
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 1500);
            }
        }))
    })
</script>
@endsection