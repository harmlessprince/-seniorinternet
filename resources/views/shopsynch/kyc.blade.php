@extends('shopsynch.layout')

@section('title', 'Connect Bank Account')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Payout Setup</h1>
        <p class="text-gray-600 text-lg">Where should we send your money?</p>
    </div>

    <form action="#" method="POST" class="space-y-6">
        <div>
            <label for="bank" class="block text-lg font-medium text-gray-700 mb-2">Bank Name</label>
            <select id="bank" name="bank" class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                <option value="">Select a Bank...</option>
                <option value="gtb">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <div>
            <label for="account_number" class="block text-lg font-medium text-gray-700 mb-2">Account Number</label>
            <input type="text" id="account_number" name="account_number" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
            <!-- Simulated resolved name -->
            <p class="mt-2 text-sm text-green-600 font-semibold hidden" id="resolved_name">✓ John Doe Enterprises</p>
        </div>

        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>KYC Disclaimer:</strong> For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.
            </p>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl shadow-md text-xl transition duration-150">
            Connect Bank Account
        </button>
    </form>
</div>
@endsection
