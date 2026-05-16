@extends('layouts.shopsynch')

@section('content')
<div class="flex-1 p-6 flex flex-col justify-center">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">ShopSynch</h1>
        <p class="text-gray-500">Let's get you set up to receive payments instantly.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
        <h2 class="text-xl font-bold text-gray-800">Add Bank Details</h2>

        <form action="{{ route('onboarding.verify') }}" method="GET" class="space-y-4">
            <div>
                <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select id="bank_name" name="bank_name" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg bg-gray-50 border">
                    <option>Select a Bank</option>
                    <option>Access Bank</option>
                    <option>GTBank</option>
                    <option>Moniepoint</option>
                    <option>Opay</option>
                    <option>Kuda Bank</option>
                </select>
            </div>

            <div>
                <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" id="account_number" name="account_number" placeholder="0123456789" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50 text-lg">
                <!-- Mock auto-resolution -->
                <p class="mt-2 text-sm text-green-600 font-medium flex items-center hidden" id="resolved_name">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    CHUKWUMA ADEBAYO
                </p>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg flex items-start mt-6">
                <svg class="h-5 w-5 text-blue-400 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xs text-blue-800">
                    For compliance and security, your payouts will be matched and sent precisely to the resolved account name above.
                </p>
            </div>

            <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors mt-6">
                Connect Bank Account
            </button>
        </form>
    </div>
</div>

<script>
    // Simple script to mock auto-resolution after 10 digits
    document.getElementById('account_number').addEventListener('input', function(e) {
        if(e.target.value.length >= 10) {
            document.getElementById('resolved_name').classList.remove('hidden');
        } else {
            document.getElementById('resolved_name').classList.add('hidden');
        }
    });
</script>
@endsection
