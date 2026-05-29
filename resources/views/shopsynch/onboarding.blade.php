@extends('shopsynch.layouts.app')

@section('title', '| Onboarding')

@section('content')
<div class="flex-1 p-6 flex flex-col justify-center" x-data="onboardingForm()">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-gray-500">Where should we send your money?</p>
    </div>

    <form @submit.prevent="submit" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border">
                <option value="" disabled>Select your bank</option>
                <option value="gtbank">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg tracking-wider">

            <template x-if="resolvedName">
                <div class="mt-2 p-3 bg-green-50 rounded-lg flex items-center text-green-800 text-sm">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span x-text="resolvedName" class="font-medium"></span>
                </div>
            </template>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN <span class="text-gray-400 font-normal">(Optional but Recommended)</span></label>
            <input type="text" x-model="identityNumber" placeholder="Enter BVN or NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border">
            <p class="mt-1 text-xs text-gray-500">For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
        </div>

        <button type="submit" class="w-full bg-black text-white font-semibold h-14 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95 flex items-center justify-center text-lg mt-8" :disabled="!isReady" :class="{ 'opacity-50 cursor-not-allowed': !isReady }">
            Connect Bank Account
        </button>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onboardingForm', () => ({
            bank: '',
            accountNumber: '',
            resolvedName: '',
            identityNumber: '',

            get isReady() {
                return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
            },

            resolveAccount() {
                this.accountNumber = this.accountNumber.replace(/\D/g, '').slice(0, 10);

                if (this.accountNumber.length === 10 && this.bank) {
                    // Simulate API call to Paystack bank resolution
                    setTimeout(() => {
                        this.resolvedName = "CHUKWUEMEKA O. EZE"; // Mock resolved name
                    }, 500);
                } else {
                    this.resolvedName = '';
                }
            },

            submit() {
                if (this.isReady) {
                    window.location.href = "{{ route('shopsynch.dashboard') }}";
                }
            }
        }))
    })
</script>
@endsection
