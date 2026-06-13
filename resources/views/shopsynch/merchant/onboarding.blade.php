@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col p-6" x-data="{ account: '', name: 'Resolving...' }">
    <div class="mt-8 mb-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Your Bank</h1>
        <p class="text-gray-600">Where should we send your money when customers pay?</p>
    </div>

    <form class="space-y-6 flex-1 flex flex-col">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option>GTBank</option>
                <option>Access Bank</option>
                <option>Opay</option>
                <option>Moniepoint</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" maxlength="10" x-model="account" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0123456789">

            <div x-show="account.length === 10" class="mt-2 text-sm text-green-600 font-medium" x-text="name"></div>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 mt-auto mb-6">
            <p class="text-xs text-gray-500 text-center">For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
        </div>

        <button type="button" onclick="window.location.href='/shopsynch/dashboard'" class="w-full bg-blue-600 text-white rounded-lg p-4 font-bold text-lg hover:bg-blue-700 transition shadow-md">
            Connect Bank Account
        </button>
    </form>
</div>
@endsection
