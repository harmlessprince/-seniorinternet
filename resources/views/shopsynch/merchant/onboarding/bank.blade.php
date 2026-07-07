@extends('shopsynch.layouts.app')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Setup Payouts</h1>
@endsection

@section('content')
<div x-data="{
        bank: '',
        accountNumber: '',
        resolvedName: '',
        loading: false,
        verifyAccount() {
            if(this.accountNumber.length === 10 && this.bank !== '') {
                this.loading = true;
                // Simulate API Call
                setTimeout(() => {
                    this.resolvedName = 'John Doe (ShopSynch Test)';
                    this.loading = false;
                }, 1000);
            } else {
                this.resolvedName = '';
            }
        },
        submit() {
            window.location.href = '{{ route('shopsynch.merchant.onboarding.verify') }}';
        }
    }" class="space-y-6">

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Where should we send your money?</h2>
        <p class="text-sm text-gray-500 mb-6">Add your bank details so we can automatically pay you when customers order.</p>

        <form @submit.prevent="submit" class="space-y-4">

            <!-- Bank Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <select x-model="bank" @change="verifyAccount" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50" required>
                    <option value="" disabled selected>Choose a bank...</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">Guaranty Trust Bank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">OPay</option>
                </select>
            </div>

            <!-- Account Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="accountNumber" @input="verifyAccount" maxlength="10" placeholder="e.g. 0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50" required>
            </div>

            <!-- Auto-Resolution State -->
            <div class="min-h-[60px]">
                <template x-if="loading">
                    <div class="flex items-center space-x-2 text-primary-dark p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <span class="text-sm font-medium">Verifying account...</span>
                    </div>
                </template>
                <template x-if="resolvedName && !loading">
                    <div class="flex items-start space-x-3 p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                        <i class="fa-solid fa-circle-check text-primary mt-0.5"></i>
                        <div>
                            <p class="text-sm font-bold text-gray-800" x-text="resolvedName"></p>
                            <p class="text-xs text-gray-500 mt-1">For compliance and security, your payouts will be matched and sent precisely to this account.</p>
                        </div>
                    </div>
                </template>
            </div>

            <button type="submit" :disabled="!resolvedName" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 mt-4 text-lg">
                Connect Bank Account
            </button>
        </form>
    </div>

</div>
@endsection
