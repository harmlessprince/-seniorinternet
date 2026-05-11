@extends('layouts.app')

@section('title', 'Onboarding - ShopSynch')

@section('content')
<div class="px-6 py-8">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500 text-lg">Where should we send your money?</p>
    </div>

    <form class="space-y-6" action="#" method="GET">
        <div>
            <label for="bank" class="block text-lg font-medium text-gray-700 mb-2">Select Bank</label>
            <select id="bank" name="bank" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 p-3 bg-gray-50 border">
                <option value="" disabled selected>Choose a bank...</option>
                <option value="gtb">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="kuda">Kuda Bank</option>
            </select>
        </div>

        <div>
            <label for="account_number" class="block text-lg font-medium text-gray-700 mb-2">Account Number</label>
            <input type="text" id="account_number" name="account_number" maxlength="10" placeholder="0123456789" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 p-3 bg-gray-50 border" oninput="resolveAccount(this.value)">

            <!-- Simulated Auto-Resolution Label -->
            <div id="account_name_resolution" class="mt-2 text-sm text-green-600 font-medium hidden">
                <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Resolved: <span id="resolved_name">CHUKWUEMEKA OBI</span>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mt-6">
            <p class="text-sm text-blue-800">
                <strong>KYC Disclaimer:</strong> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Connect Bank Account
            </button>
            <p class="text-center text-gray-400 text-sm mt-3">Secured by Paystack</p>
        </div>
    </form>

    <div class="mt-10 border-t border-gray-200 pt-8">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Identity Verification (Optional)</h3>
        <p class="text-gray-500 text-sm mb-4">Speed up your payout limits by verifying your identity.</p>
        <div class="flex space-x-3">
            <input type="text" placeholder="Enter BVN or NIN" class="block w-full text-base border-gray-300 rounded-lg shadow-sm p-3 bg-gray-50 border">
            <button type="button" class="px-4 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">Verify</button>
        </div>
    </div>
</div>

<script>
    function resolveAccount(val) {
        const resolutionDiv = document.getElementById('account_name_resolution');
        if (val.length === 10) {
            resolutionDiv.classList.remove('hidden');
        } else {
            resolutionDiv.classList.add('hidden');
        }
    }
</script>
@endsection
