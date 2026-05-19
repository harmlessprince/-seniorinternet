@extends('shopsynch.layout')

@section('title', 'Setup Payout Details')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Setup Payout Details</h1>
@endsection

@section('content')
<div class="mt-4">
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-800">Where should we send your money?</h2>
        <p class="text-sm text-gray-500 mt-1">Add your bank details so you can receive payouts seamlessly.</p>
    </div>

    <form action="#" method="POST" class="space-y-5">
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select id="bank" name="bank" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border shadow-sm bg-white" required>
                    <option value="" disabled selected>Select your bank</option>
                    <option value="access">Access Bank</option>
                    <option value="gtbank">GTBank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">Opay</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
            </div>
        </div>

        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account_number" name="account_number" maxlength="10" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-lg" placeholder="e.g. 0123456789" required>
        </div>

        <!-- Auto-Resolution Label Example -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-center">
            <i class="fa-solid fa-circle-check text-green-500 mr-2"></i>
            <div>
                <p class="text-xs text-green-800 font-medium uppercase tracking-wide">Resolved Account Name</p>
                <p class="text-sm text-green-900 font-bold">CHUKWUDI EMEKA JOHN</p>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 mt-4 flex items-start">
            <i class="fa-solid fa-shield-halved text-blue-500 mt-0.5 mr-2"></i>
            <p class="text-xs text-blue-800">
                <strong>For compliance and security</strong>, your payouts will be matched and sent precisely to <span class="font-semibold">CHUKWUDI EMEKA JOHN</span>.
            </p>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Connect Bank Account
            </button>
        </div>
    </form>
</div>
@endsection
