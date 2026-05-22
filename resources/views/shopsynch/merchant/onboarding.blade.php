@extends('shopsynch.layout')

@section('title', 'Onboarding & Payout Setup')

@section('content')
<div class="p-6">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">ShopSynch</h1>
        <p class="text-gray-500 text-lg">Set up your payouts to start generating links.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">1. Bank Details</h2>
        <form>
            <div class="mb-5">
                <label for="bank" class="block text-sm font-medium text-gray-700 mb-2">Select Bank</label>
                <select id="bank" name="bank" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    <option value="">Choose a bank...</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div class="mb-5">
                <label for="account_number" class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
                <input type="text" id="account_number" name="account_number" placeholder="e.g. 0123456789" maxlength="10" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
            </div>

            <div class="mb-5 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-sm text-blue-800 font-medium">Account Name: <span class="font-bold text-blue-900">[Resolved Account Name]</span></p>
                <p class="text-xs text-blue-600 mt-1">For compliance and security, your payouts will be matched and sent precisely to this account.</p>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">2. Simple Verification</h2>
        <p class="text-sm text-gray-500 mb-4">Recommended to instantly verify account holder matches merchant name.</p>

        <div class="mb-4">
            <label for="bvn_nin" class="block text-sm font-medium text-gray-700 mb-2">BVN or NIN</label>
            <input type="text" id="bvn_nin" name="bvn_nin" placeholder="Enter BVN or NIN" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
        </div>
    </div>

    <button type="button" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg py-4 rounded-xl shadow-md transition duration-150 ease-in-out">
        Connect Bank Account
    </button>
</div>
@endsection
