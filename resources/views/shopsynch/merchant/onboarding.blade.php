@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col pt-12 px-6 pb-6 overflow-y-auto" x-data="onboardingForm()">
    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">ShopSynch</h1>
        <p class="text-gray-500 mt-2 text-sm">Set up your payouts to start selling.</p>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex-grow flex flex-col justify-center">

        <!-- Step Indicator -->
        <div class="flex items-center justify-center mb-8 space-x-2">
            <div class="w-2.5 h-2.5 rounded-full" :class="step === 1 ? 'bg-indigo-600' : 'bg-gray-200'"></div>
            <div class="w-8 h-1 rounded-full" :class="step === 2 ? 'bg-indigo-600' : 'bg-gray-100'"></div>
            <div class="w-2.5 h-2.5 rounded-full" :class="step === 2 ? 'bg-indigo-600' : 'bg-gray-200'"></div>
        </div>

        <!-- Step 1: Bank Details -->
        <div x-show="step === 1" x-transition.opacity>
            <h2 class="text-xl font-bold text-gray-800 mb-6">Where should we send your money?</h2>

            <form @submit.prevent="verifyAccount">
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Select Bank</label>
                    <div class="relative">
                        <select x-model="bank" class="block w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl bg-gray-50 border appearance-none transition-colors">
                            <option value="" disabled selected>Choose your bank</option>
                            <option value="gtbank">GTBank</option>
                            <option value="access">Access Bank</option>
                            <option value="opay">Opay</option>
                            <option value="moniepoint">Moniepoint</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="mb-5 relative">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Account Number</label>
                    <input type="tel" maxlength="10" x-model="accountNumber" @input="checkAccountLength" class="block w-full px-4 py-3 border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 border text-lg tracking-widest placeholder-gray-400 transition-colors" placeholder="0123456789">

                    <!-- Resolution Loader -->
                    <div x-show="resolving" class="absolute right-4 top-[2.4rem] text-indigo-500">
                        <i class="fa-solid fa-circle-notch fa-spin"></i>
                    </div>
                </div>

                <!-- Resolved Name Display -->
                <div x-show="resolvedName" x-transition class="mb-6 p-4 bg-green-50 rounded-xl border border-green-100 flex items-start space-x-3">
                    <div class="mt-0.5 text-green-500"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <p class="text-xs text-green-700 font-semibold uppercase tracking-wider mb-1">Account Verified</p>
                        <p class="text-sm font-bold text-gray-900" x-text="resolvedName"></p>
                    </div>
                </div>

                <div class="bg-blue-50 text-blue-800 text-xs p-4 rounded-xl mb-6 flex items-start space-x-3">
                    <i class="fa-solid fa-shield-halved mt-0.5"></i>
                    <p>For compliance and security, your payouts will be matched and sent precisely to the verified name above.</p>
                </div>

                <button type="submit" :disabled="!resolvedName || loading" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                    <span x-show="!loading">Connect Bank Account</span>
                    <span x-show="loading"><i class="fa-solid fa-circle-notch fa-spin"></i> Connecting...</span>
                </button>
            </form>
        </div>

        <!-- Step 2: KYC Verification -->
        <div x-show="step === 2" x-transition.opacity style="display: none;">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 mb-4">
                    <i class="fa-solid fa-id-card text-xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">Final Verification</h2>
                <p class="text-sm text-gray-500 mt-2">Just one more step to secure your account.</p>
            </div>

            <form @submit.prevent="finishOnboarding">
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">BVN or NIN (Optional)</label>
                    <input type="tel" x-model="kycId" class="block w-full px-4 py-3 border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 border text-base placeholder-gray-400" placeholder="Enter your 11-digit ID">
                    <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-lock text-gray-400 mr-1"></i> Your data is encrypted and never shared.</p>
                </div>

                <div class="space-y-3">
                    <button type="submit" :disabled="loading" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-all">
                        <span x-show="!loading">Complete Setup</span>
                        <span x-show="loading"><i class="fa-solid fa-circle-notch fa-spin"></i> Verifying...</span>
                    </button>
                    <button type="button" @click="skipKyc" class="w-full flex justify-center py-3.5 px-4 border border-gray-300 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition-all">
                        Skip for now
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    function onboardingForm() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            resolvedName: null,
            resolving: false,
            loading: false,
            kycId: '',

            checkAccountLength() {
                // Ensure only digits
                this.accountNumber = this.accountNumber.replace(/\D/g, '');

                if (this.accountNumber.length === 10 && this.bank !== '') {
                    this.resolveAccount();
                } else {
                    this.resolvedName = null;
                }
            },

            resolveAccount() {
                this.resolving = true;
                this.resolvedName = null;

                // Simulate API call to Paystack/Flutterwave
                setTimeout(() => {
                    this.resolving = false;
                    // Mock resolution based on random check
                    if (this.accountNumber.startsWith('0')) {
                        this.resolvedName = "OLUWAFEMI ADEBAYO";
                    } else {
                        this.resolvedName = "CHUKWUEMEKA NWACHUKWU";
                    }
                }, 1200);
            },

            verifyAccount() {
                if(!this.resolvedName) return;
                this.loading = true;
                setTimeout(() => {
                    this.loading = false;
                    this.step = 2; // Move to KYC
                }, 800);
            },

            finishOnboarding() {
                this.loading = true;
                setTimeout(() => {
                    window.location.href = '{{ route("shopsynch.dashboard") }}';
                }, 1000);
            },

            skipKyc() {
                window.location.href = '{{ route("shopsynch.dashboard") }}';
            }
        }
    }
</script>
@endsection