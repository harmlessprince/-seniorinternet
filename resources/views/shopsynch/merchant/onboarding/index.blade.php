@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col p-6 relative bg-white" x-data="onboardingData()">

    <!-- Header -->
    <div class="text-center mt-8 mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Your Bank</h1>
        <p class="text-sm text-gray-500">We need this to send your payouts automatically when customers pay.</p>
    </div>

    <!-- Form -->
    <div class="space-y-6 flex-grow">
        <!-- Bank Name Dropdown -->
        <div>
            <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select id="bank_name" x-model="bank" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm p-3 border bg-gray-50">
                <option value="" disabled>Select your bank</option>
                <option value="gtbank">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="kuda">Kuda</option>
            </select>
        </div>

        <!-- Account Number Input -->
        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account_number" x-model="accountNumber" maxlength="10" placeholder="e.g. 0123456789" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-lg p-3 border bg-gray-50" pattern="\d*">
            <p class="mt-1 text-xs text-gray-500" x-show="accountNumber.length > 0 && accountNumber.length < 10">Please enter a 10-digit account number.</p>
        </div>

        <!-- Auto-Resolution Name -->
        <div x-show="resolvedName" class="p-4 bg-green-50 border border-green-200 rounded-lg flex items-center transition-all duration-300 ease-in-out" style="display: none;">
            <div class="flex-shrink-0 text-green-500 mr-3">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-green-800" x-text="resolvedName"></p>
                <p class="text-xs text-green-600 mt-1">Verified via Paystack</p>
            </div>
        </div>

        <div x-show="isResolving" class="p-4 flex items-center justify-center space-x-2 text-sm text-gray-500" style="display: none;">
             <i class="fa-solid fa-spinner fa-spin text-green-500"></i>
             <span>Verifying account details...</span>
        </div>

    </div>

    <!-- Footer Area -->
    <div class="mt-auto pt-6 border-t border-gray-100">
        <p class="text-xs text-gray-400 text-center mb-4">
            <i class="fa-solid fa-shield-halved mr-1"></i>
            For compliance and security, your payouts will be matched and sent precisely to <span class="font-bold text-gray-600" x-text="resolvedName ? resolvedName : 'the verified name'"></span>.
        </p>

        <button
            @click="connectBank()"
            :disabled="!isReady"
            class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 flex justify-center items-center"
            :class="{ 'bg-green-600 hover:bg-green-700 active:scale-95': isReady, 'bg-gray-300 cursor-not-allowed': !isReady }"
        >
            <span x-show="!isConnecting">Connect Bank Account</span>
            <span x-show="isConnecting" style="display: none;">
                <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Connecting...
            </span>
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

            get isReady() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            init() {
                this.$watch('accountNumber', (value) => {
                    // Only allow digits
                    this.accountNumber = value.replace(/\D/g, '').substring(0, 10);

                    if (this.accountNumber.length === 10 && this.bank !== '') {
                        this.resolveAccount();
                    } else {
                        this.resolvedName = '';
                        this.isResolving = false;
                    }
                });

                this.$watch('bank', (value) => {
                    if (this.accountNumber.length === 10 && value !== '') {
                        this.resolveAccount();
                    } else {
                        this.resolvedName = '';
                    }
                });
            },

            resolveAccount() {
                this.resolvedName = '';
                this.isResolving = true;

                // Mock API call delay
                setTimeout(() => {
                    // Mock data
                    const mockNames = {
                        'gtbank': 'CHUKWUEMEKA JOHN DOE',
                        'access': 'JANE OLUWASEYI SMITH',
                        'opay': 'KOLAWOLE ADEBAYO',
                        'moniepoint': 'XYZ ENTERPRISE',
                        'kuda': 'AMAKA GRACE NWA'
                    };

                    this.resolvedName = mockNames[this.bank] || 'VERIFIED MERCHANT NAME';
                    this.isResolving = false;
                }, 1200);
            },

            connectBank() {
                if (!this.isReady) return;

                this.isConnecting = true;

                // Mock connection delay
                setTimeout(() => {
                    // Redirect to dashboard
                    window.location.href = "{{ route('shopsynch.merchant.dashboard.index') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection