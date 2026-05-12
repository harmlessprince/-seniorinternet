@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-900">Setup Payouts</h1>
    </div>
@endsection

@section('content')
<div class="p-6">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Where should we send your money?</h2>
        <p class="text-gray-600 text-sm">Connect your bank account to start receiving payments from your Smart Order Links instantly.</p>
    </div>

    <form class="space-y-6" onsubmit="event.preventDefault(); window.location.href='/';">
        <!-- Bank Name -->
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <select id="bank" name="bank" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-white" required>
                <option value="" disabled selected>Select your bank</option>
                <option value="access">Access Bank</option>
                <option value="gtb">Guaranty Trust Bank</option>
                <option value="moniepoint">Moniepoint Microfinance Bank</option>
                <option value="opay">OPay</option>
                <option value="zenith">Zenith Bank</option>
            </select>
        </div>

        <!-- Account Number -->
        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" id="account_number" name="account_number" maxlength="10" placeholder="e.g. 0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900" required oninput="resolveAccount(this.value)">

            <!-- Auto Resolution State (Simulated) -->
            <div id="resolution_success" class="hidden mt-2 p-3 bg-green-50 border border-green-200 rounded-md flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-sm text-green-800 font-medium">Oluwaseun Adebayo</span>
            </div>
            <div id="resolution_loading" class="hidden mt-2 p-3 text-sm text-gray-500 flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Verifying account...
            </div>
        </div>

        <!-- Optional KYC -->
        <div>
            <label for="bvn_nin" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN <span class="text-gray-400 font-normal">(Optional but recommended)</span></label>
            <input type="text" id="bvn_nin" name="bvn_nin" placeholder="Enter 11-digit number" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900">
            <p class="mt-1 text-xs text-gray-500">Helps us verify your identity instantly and increase your payout limits.</p>
        </div>

        <!-- Disclaimer -->
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mt-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        For compliance and security, your payouts will be matched and sent precisely to the verified account name.
                    </p>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Connect Bank Account
            </button>
        </div>
    </form>
</div>

<script>
    function resolveAccount(val) {
        const successDiv = document.getElementById('resolution_success');
        const loadingDiv = document.getElementById('resolution_loading');

        if (val.length === 10) {
            loadingDiv.classList.remove('hidden');
            successDiv.classList.add('hidden');

            // Simulate API call
            setTimeout(() => {
                loadingDiv.classList.add('hidden');
                successDiv.classList.remove('hidden');
            }, 1000);
        } else {
            loadingDiv.classList.add('hidden');
            successDiv.classList.add('hidden');
        }
    }
</script>
@endsection
