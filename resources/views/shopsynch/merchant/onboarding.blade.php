@extends('shopsynch.layout')

@section('title', 'ShopSynch - Connect Bank')

@section('content')
<div class="flex-grow flex flex-col p-6">
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Your Bank</h1>
        <p class="text-sm text-gray-600">Where should we send your money?</p>
    </div>

    <form action="#" method="POST" class="space-y-6 flex-grow">
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select id="bank" name="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border">
                <option value="">Select your bank</option>
                <option value="gtb">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account_number" name="account_number" placeholder="10-digit account number" maxlength="10" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border">
        </div>

        <div id="account_resolution" class="hidden bg-green-50 border border-green-200 p-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="text-sm font-medium text-green-800">John Doe Merchant Ent.</span>
        </div>

        <div class="pt-2">
             <label for="bvn" class="block text-sm font-medium text-gray-700 mb-1">BVN / NIN (Optional Verification)</label>
             <input type="text" id="bvn" name="bvn" placeholder="11-digit BVN or NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border">
             <p class="text-xs text-gray-500 mt-1">Recommended for faster payouts.</p>
        </div>

        <div class="bg-blue-50 p-3 rounded-lg mt-4">
            <p class="text-xs text-blue-800">
                <strong>Disclaimer:</strong> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>
        </div>

        <div class="mt-auto pt-8 pb-4">
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-colors text-lg">
                Connect Bank Account
            </button>
        </div>
    </form>
</div>

<script>
    // Simulate bank resolution
    document.getElementById('account_number').addEventListener('input', function(e) {
        if(e.target.value.length === 10) {
            document.getElementById('account_resolution').classList.remove('hidden');
        } else {
            document.getElementById('account_resolution').classList.add('hidden');
        }
    });
</script>
@endsection