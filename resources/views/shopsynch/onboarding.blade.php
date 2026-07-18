@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('content')
<div x-data="onboardingData()" class="flex flex-col h-full bg-white flex-grow">

    <!-- Header -->
    <header class="pt-10 pb-6 px-6 bg-primary text-white rounded-b-3xl shadow-md">
        <h1 class="text-2xl font-bold mb-1">Setup Payouts</h1>
        <p class="text-sm opacity-90">Where should we send your money?</p>
    </header>

    <div class="px-6 py-8 flex-grow overflow-y-auto">

        <!-- Step 1: Bank Details -->
        <div x-show="step === 1" x-transition.opacity.duration.300ms>
            <div class="mb-6">
                <div class="flex items-center text-primary font-semibold mb-2">
                    <div class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs mr-2">1</div>
                    Bank Details
                </div>
                <p class="text-gray-500 text-sm mb-4">Let's connect your bank account for secure, instant payouts.</p>
            </div>

            <form @submit.prevent="verifyAccount">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                        <div class="relative">
                            <select x-model="bank" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 appearance-none border">
                                <option value="" disabled>Select your bank</option>
                                <option value="Access Bank">Access Bank</option>
                                <option value="GTBank">GTBank</option>
                                <option value="Moniepoint">Moniepoint</option>
                                <option value="Opay">Opay</option>
                                <option value="Zenith Bank">Zenith Bank</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                <i class="fas fa-chevron-down text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                        <input type="text" x-model="accountNumber" @input="resolveAccount" placeholder="e.g. 0123456789" maxlength="10" inputmode="numeric" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border">
                    </div>

                    <!-- Account Resolution Notice -->
                    <div x-show="resolving" class="text-sm text-gray-500 flex items-center">
                        <i class="fas fa-circle-notch fa-spin mr-2 text-primary"></i> Resolving account...
                    </div>

                    <div x-show="resolvedName" class="bg-emerald-50 border border-emerald-100 p-4 rounded-xl flex items-start" style="display: none;">
                        <i class="fas fa-check-circle text-primary mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-emerald-800" x-text="resolvedName"></p>
                            <p class="text-xs text-emerald-600 mt-1">For compliance and security, your payouts will be matched and sent precisely to this account.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" :disabled="!isStep1Valid()" :class="{ 'opacity-50 cursor-not-allowed': !isStep1Valid() }" class="w-full bg-primary hover:bg-primary_dark text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition-all transform active:scale-95 flex items-center justify-center">
                        <span>Continue</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 2: Verification (BVN/NIN) -->
        <div x-show="step === 2" x-transition.opacity.duration.300ms style="display: none;">
            <div class="mb-6">
                <button @click="step = 1" class="text-gray-400 hover:text-gray-600 mb-4 inline-block">
                    <i class="fas fa-arrow-left"></i> Back
                </button>

                <div class="flex items-center text-primary font-semibold mb-2">
                    <div class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs mr-2">2</div>
                    Identity Verification
                </div>
                <p class="text-gray-500 text-sm mb-4">Please provide your BVN or NIN to instantly verify the account holder matches.</p>
            </div>

            <form @submit.prevent="completeOnboarding">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Verification Type</label>
                        <div class="flex space-x-4">
                            <label class="flex-1 cursor-pointer">
                                <div class="border rounded-xl p-3 flex items-center justify-center transition-colors" :class="idType === 'bvn' ? 'border-primary bg-emerald-50 text-primary' : 'border-gray-200 bg-gray-50 text-gray-600'">
                                    <input type="radio" x-model="idType" value="bvn" class="sr-only">
                                    <span class="font-medium">BVN</span>
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <div class="border rounded-xl p-3 flex items-center justify-center transition-colors" :class="idType === 'nin' ? 'border-primary bg-emerald-50 text-primary' : 'border-gray-200 bg-gray-50 text-gray-600'">
                                    <input type="radio" x-model="idType" value="nin" class="sr-only">
                                    <span class="font-medium">NIN</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" x-text="idType === 'bvn' ? 'BVN Number (11 digits)' : 'NIN Number (11 digits)'"></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" x-model="idNumber" placeholder="Enter 11 digits" maxlength="11" inputmode="numeric" class="block w-full pl-11 rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border">
                        </div>
                        <p class="text-xs text-gray-500 mt-2 flex items-center">
                            <i class="fas fa-lock text-gray-400 mr-1"></i> Your data is securely encrypted.
                        </p>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" :disabled="!isStep2Valid() || submitting" :class="{ 'opacity-50 cursor-not-allowed': !isStep2Valid() || submitting }" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition-all transform active:scale-95 flex items-center justify-center">
                        <span x-show="!submitting">Connect Bank Account</span>
                        <span x-show="submitting" class="flex items-center">
                            <i class="fas fa-spinner fa-spin mr-2"></i> Processing...
                        </span>
                    </button>
                </div>

                <div class="mt-4 text-center">
                    <button type="button" @click="skipVerification" class="text-sm font-medium text-gray-500 hover:text-gray-800">Skip for now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function onboardingData() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolving: false,
            resolvedName: '',
            idType: 'bvn',
            idNumber: '',
            submitting: false,

            resolveAccount() {
                this.accountNumber = this.accountNumber.replace(/[^0-9]/g, ''); // numbers only
                this.resolvedName = '';

                if (this.accountNumber.length === 10 && this.bank) {
                    this.resolving = true;
                    // Mock API call delay
                    setTimeout(() => {
                        this.resolving = false;
                        this.resolvedName = 'Oluwafemi ADEBAYO'; // Mock resolved name
                    }, 800);
                }
            },

            isStep1Valid() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            verifyAccount() {
                if (this.isStep1Valid()) {
                    this.step = 2;
                }
            },

            isStep2Valid() {
                return this.idNumber.length === 11;
            },

            completeOnboarding() {
                if (this.isStep2Valid()) {
                    this.submitting = true;
                    // Mock API call
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.dashboard') }}";
                    }, 1000);
                }
            },

            skipVerification() {
                this.submitting = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }, 500);
            }
        }
    }
</script>
@endsection
