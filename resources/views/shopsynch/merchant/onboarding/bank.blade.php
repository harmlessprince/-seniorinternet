@extends('shopsynch.layouts.app')

@section('title', 'Onboarding - Connect Bank')

@section('content')
<div class="flex-grow overflow-y-auto p-6" x-data="{
    accountNumber: '',
    bankName: '',
    resolvedName: '',
    resolveAccount() {
        if (this.accountNumber.length === 10 && this.bankName !== '') {
            // Simulate API call to Paystack Bank Resolution
            this.resolvedName = 'Loading...';
            setTimeout(() => {
                this.resolvedName = 'JOHN DOE';
            }, 1000);
        } else {
            this.resolvedName = '';
        }
    }
}">
    <h1 class="text-2xl font-bold mb-2">Connect Your Bank</h1>
    <p class="text-gray-600 mb-6 text-sm">Where should we send your payouts?</p>

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select x-model="bankName" @change="resolveAccount" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Select a Bank</option>
                <option value="access">Access Bank</option>
                <option value="gtb">Guaranty Trust Bank</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="opay">OPay</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="0123456789" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div x-show="resolvedName !== ''" class="mt-4 p-4 bg-green-50 rounded-lg border border-green-200">
            <p class="text-sm text-green-700 font-medium">Account verified:</p>
            <p class="text-lg font-bold text-green-900" x-text="resolvedName"></p>
        </div>

        <p class="text-xs text-gray-500 mt-4">
            <i class="fa-solid fa-shield-halved mr-1"></i> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
        </p>

        <button class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-lg mt-8 shadow-md hover:bg-blue-700 transition"
            x-bind:disabled="resolvedName === '' || resolvedName === 'Loading...'"
            x-bind:class="{'opacity-50 cursor-not-allowed': resolvedName === '' || resolvedName === 'Loading...'}">
            Connect Bank Account
        </button>
    </div>
</div>
@endsection
