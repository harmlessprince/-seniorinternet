@extends('shopsynch.layouts.app')

@section('title', 'Payout Setup')

@section('content')
    <!-- Header -->
    <header class="bg-white p-4 border-b border-gray-200 flex items-center gap-3">
        <a href="/shopsynch" class="text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold">Payout Setup</h1>
    </header>

    <!-- Main Content -->
    <main class="flex-grow overflow-y-auto bg-gray-50 p-4" x-data="payoutSetup()">

        <div class="mb-6">
            <h2 class="text-xl font-bold mb-2">Where should we send your money?</h2>
            <p class="text-sm text-gray-500">Connect your bank account to receive payments from your smart links.</p>
        </div>

        <form @submit.prevent="connectBank" class="space-y-4">

            <!-- Bank Dropdown -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Select Bank</label>
                <div class="relative">
                    <select x-model="bank" class="w-full p-3 border border-gray-300 rounded-lg appearance-none bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="" disabled selected>Choose your bank</option>
                        <option value="gtb">Guaranty Trust Bank (GTB)</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">OPay</option>
                        <option value="moniepoint">Moniepoint</option>
                        <option value="zenith">Zenith Bank</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <!-- Account Number -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="resolveAccount" placeholder="10-digit account number" maxlength="10" inputmode="numeric" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Account Name Resolution (Simulated) -->
            <div x-show="isResolving" class="flex items-center gap-2 text-sm text-blue-600 p-2">
                <i class="fas fa-circle-notch fa-spin"></i> Verifying account...
            </div>

            <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-start gap-3">
                <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                <div>
                    <p class="text-xs text-green-700 font-medium">Account verified</p>
                    <p class="text-sm font-bold text-green-900" x-text="resolvedName"></p>
                </div>
            </div>

            <!-- KYC Disclaimer -->
            <div class="bg-gray-100 rounded-lg p-3 text-xs text-gray-600">
                <i class="fas fa-shield-alt text-gray-400 mr-1"></i>
                For compliance and security, your payouts will be matched and sent precisely to <span class="font-bold" x-text="resolvedName || 'the verified account name'"></span>.
            </div>

            <!-- Optional Verification (BVN/NIN) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">BVN or NIN <span class="text-xs text-gray-400 font-normal">(Optional but recommended)</span></label>
                <input type="text" placeholder="Enter your 11-digit BVN or NIN" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-[10px] text-gray-500 mt-1">This helps us verify your identity faster and lift payout limits.</p>
            </div>

            <!-- Submit Button -->
            <button type="submit" :disabled="!resolvedName" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg shadow-md hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed flex justify-center items-center gap-2 mt-6">
                <span x-show="!isLoading">Connect Bank Account</span>
                <span x-show="isLoading"><i class="fas fa-circle-notch fa-spin"></i> Connecting...</span>
            </button>

        </form>
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('payoutSetup', () => ({
                bank: '',
                accountNumber: '',
                isResolving: false,
                resolvedName: '',
                isLoading: false,

                resolveAccount() {
                    this.resolvedName = '';
                    if (this.accountNumber.length === 10 && this.bank) {
                        this.isResolving = true;
                        // Simulate API call to resolve account name
                        setTimeout(() => {
                            this.isResolving = false;
                            this.resolvedName = 'JOHN DOE MERCHANTS ENTERPRISE';
                        }, 1000);
                    }
                },

                connectBank() {
                    if (!this.resolvedName) return;

                    this.isLoading = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.isLoading = false;
                        window.location.href = '/shopsynch';
                    }, 1500);
                }
            }))
        })
    </script>
@endsection