@extends('shopsynch.layout')

@section('title', 'Merchant Onboarding - ShopSynch')

@section('content')
<div x-data="onboarding()" class="flex flex-col h-full bg-white p-6 pt-12">

    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-sm text-gray-500">Tell us where to send your money</p>
    </div>

    <!-- Progress Indicator -->
    <div class="flex justify-center mb-8 space-x-2">
        <div class="h-2 w-16 rounded-full transition-colors duration-300" :class="step >= 1 ? 'bg-indigo-600' : 'bg-gray-200'"></div>
        <div class="h-2 w-16 rounded-full transition-colors duration-300" :class="step >= 2 ? 'bg-indigo-600' : 'bg-gray-200'"></div>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition.opacity class="flex-grow">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <div class="relative">
                    <select x-model="bank" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md border shadow-sm appearance-none bg-white">
                        <option value="">Select a Bank</option>
                        <option value="gtb">GTBank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" maxlength="10" placeholder="0123456789" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3 text-lg" @input="resolveAccount">
            </div>

            <!-- Auto-Resolved Name -->
            <div x-show="resolvedName" x-transition class="bg-green-50 border border-green-200 p-4 rounded-md flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                <div>
                    <p class="text-sm font-medium text-green-800" x-text="resolvedName"></p>
                    <p class="text-xs text-green-600">Account verified</p>
                </div>
            </div>

            <div class="bg-blue-50 p-4 rounded-md mt-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-blue-700">
                            For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-auto pt-8">
            <button @click="nextStep" :disabled="!isStep1Valid" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition.opacity style="display: none;" class="flex-grow">
        <div class="space-y-5">
            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-md mb-6">
                 <p class="text-sm text-yellow-800">
                    <strong>Recommended:</strong> Verify your identity to unlock higher payout limits and faster settlements.
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Verification Type</label>
                <div class="flex space-x-4 mb-4">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" x-model="verifyType" value="bvn" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-sm text-gray-700">BVN</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" x-model="verifyType" value="nin" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-sm text-gray-700">NIN</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" x-text="verifyType === 'bvn' ? 'Bank Verification Number (11 digits)' : 'National Identity Number (11 digits)'"></label>
                <input type="text" x-model="verifyNumber" maxlength="11" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3 text-lg" :placeholder="verifyType === 'bvn' ? 'Enter your BVN' : 'Enter your NIN'">
            </div>
        </div>

        <div class="mt-auto pt-8 flex flex-col space-y-3">
            <button @click="finishSetup" :disabled="verifyNumber.length !== 11" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                Verify & Complete Setup
            </button>
            <button @click="skipSetup" class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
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
            verifyType: 'bvn',
            verifyNumber: '',

            get isStep1Valid() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            resolveAccount() {
                // Simulate API call to resolve account name
                if (this.accountNumber.length === 10 && this.bank !== '') {
                    // Mock resolution delay
                    setTimeout(() => {
                        this.resolvedName = "JOHN DOE MERCHANTS";
                    }, 500);
                } else {
                    this.resolvedName = '';
                }
            },

            nextStep() {
                if (this.isStep1Valid) {
                    this.step = 2;
                }
            },

            finishSetup() {
                // Simulate saving data and redirecting
                window.location.href = '/shopsynch/dashboard';
            },

            skipSetup() {
                window.location.href = '/shopsynch/dashboard';
            }
        }));
    });
</script>
@endsection