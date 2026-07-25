@extends('shopsynch.layouts.app')

@section('content')
<div class="flex flex-col min-h-screen p-6" x-data="onboardingData()">
    <div class="mt-8 mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-800">Setup Payouts</h1>
        <p class="text-gray-500 mt-2 text-sm">Where should we send your money?</p>
    </div>

    <div class="flex-1 space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bank" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                <option value="">Select your bank</option>
                <option value="GTBank">GTBank</option>
                <option value="Access Bank">Access Bank</option>
                <option value="Opay">Opay</option>
                <option value="Moniepoint">Moniepoint</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="10 digit account number" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
        </div>

        <div x-show="isResolving" class="text-sm text-gray-500 italic mt-1">
            <i class="fas fa-circle-notch fa-spin mr-1"></i> Resolving account details...
        </div>

        <div x-show="resolvedName" class="bg-green-50 p-4 rounded-lg border border-green-200 mt-2 transition-all duration-300">
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-lg"></i>
                <div>
                    <p class="text-sm text-green-800 font-medium">Account Verified</p>
                    <p class="text-lg font-bold text-gray-800 mt-1" x-text="resolvedName"></p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mt-4">
            <p class="text-xs text-blue-800">
                <i class="fas fa-shield-alt mr-1"></i>
                <strong>KYC Disclaimer:</strong> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>
        </div>
    </div>

    <div class="mt-8 mb-4">
        <button
            @click="connectBank"
            :disabled="!resolvedName"
            :class="resolvedName ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
            class="w-full py-4 rounded-xl font-bold text-lg shadow-sm transition-colors duration-200"
        >
            <span x-show="!isConnecting">Connect Bank Account</span>
            <span x-show="isConnecting"><i class="fas fa-spinner fa-spin mr-2"></i>Connecting...</span>
        </button>
    </div>
</div>

<script>
    function onboardingData() {
        return {
            bank: '',
            accountNumber: '',
            resolvedName: '',
            isResolving: false,
            isConnecting: false,

            resolveAccount() {
                this.resolvedName = '';
                // Only resolve if 10 digits
                if (this.accountNumber.replace(/\D/g,'').length === 10 && this.bank) {
                    this.isResolving = true;
                    // Simulate API Call delay
                    setTimeout(() => {
                        this.isResolving = false;
                        this.resolvedName = "CHUKWUEMEKA O. ADEBAYO"; // Simulated mock name
                    }, 1200);
                }
            },

            connectBank() {
                if(!this.resolvedName) return;

                this.isConnecting = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
