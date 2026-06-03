@extends('shopsynch.layout')

@section('title', 'ShopSynch - Setup Payouts')

@section('content')
<div class="flex-1 p-6" x-data="{
        bank: '',
        accountNumber: '',
        resolvedName: '',
        isResolving: false,
        resolveAccount() {
            if (this.accountNumber.length === 10) {
                this.isResolving = true;
                // Simulate API call for bank resolution
                setTimeout(() => {
                    this.resolvedName = 'JOHN DOE BUSINESS ENTERPRISE';
                    this.isResolving = false;
                }, 800);
            } else {
                this.resolvedName = '';
            }
        }
    }">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-gray-600 text-sm">Where should we send your money? Let's connect your bank account.</p>
    </div>

    <form @submit.prevent="window.location.href='{{ route('shopsynch.dashboard') }}'" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
            <select x-model="bank" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-white border">
                <option value="">Choose a bank...</option>
                <option value="access">Access Bank</option>
                <option value="gtb">GTBank</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="opay">Opay</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" required placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-white border text-lg tracking-widest">
        </div>

        <div x-show="isResolving" x-cloak class="text-sm text-blue-600 flex items-center">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Resolving account...
        </div>

        <div x-show="resolvedName" x-cloak class="bg-green-50 border border-green-200 p-4 rounded-lg">
            <p class="text-xs text-green-600 mb-1 font-semibold uppercase tracking-wider">Account Found</p>
            <p class="text-green-900 font-bold" x-text="resolvedName"></p>
        </div>

        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex items-start space-x-3">
            <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-xs text-blue-800 leading-relaxed">
                For compliance and security, your payouts will be matched and sent precisely to <strong x-show="resolvedName" x-text="resolvedName">the resolved name</strong><span x-show="!resolvedName">the resolved name</span>.
            </p>
        </div>

        <button type="submit" :disabled="!resolvedName || isResolving" class="w-full bg-black text-white font-semibold py-4 px-4 rounded-xl shadow hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-lg">
            Connect Bank Account
        </button>
    </form>
</div>
@endsection
