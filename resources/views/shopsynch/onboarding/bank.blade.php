@extends('shopsynch.layouts.main')

@section('title', 'Connect Bank')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Setup Payouts</h1>
@endsection

@section('main_classes', 'bg-gray-50 p-4')

@section('content')
<div class="mt-4" x-data="{ account: '', name: '', loading: false, resolveName() { if(this.account.length === 10) { this.loading = true; setTimeout(() => { this.name = 'JOHN DOE'; this.loading = false; }, 1000); } else { this.name = ''; } } }">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-building-columns text-2xl"></i>
            </div>
            <h2 class="text-lg font-bold text-gray-800">Where should we send your money?</h2>
            <p class="text-gray-500 text-sm mt-2">Connect your bank account to receive payments instantly.</p>
        </div>

        <form action="{{ route('shopsynch.onboarding.verify') }}" method="GET">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <div class="relative">
                    <select class="w-full pl-3 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white text-gray-700 text-lg">
                        <option value="">Select Bank</option>
                        <option value="gtb">GTBank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" x-model="account" @input="resolveName" maxlength="10" placeholder="0123456789" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg tracking-wider">
            </div>

            <div x-show="loading" class="mb-4 p-3 bg-blue-50 text-blue-700 rounded-lg flex items-center text-sm">
                <i class="fa-solid fa-spinner fa-spin mr-2"></i> Resolving account details...
            </div>

            <div x-show="name !== ''" class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg" style="display: none;">
                <p class="text-xs text-green-800 font-medium uppercase tracking-wider mb-1">Resolved Name</p>
                <p class="text-lg font-bold text-green-900" x-text="name"></p>
                <p class="text-xs text-green-700 mt-2"><i class="fa-solid fa-shield-check mr-1"></i> For compliance and security, your payouts will be matched and sent precisely to this account.</p>
            </div>

            <button type="submit" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-colors text-lg" :disabled="name === ''" :class="{ 'opacity-50 cursor-not-allowed': name === '' }">
                Connect Bank Account
            </button>
        </form>
    </div>
</div>
@endsection
