@extends('shopsynch.layout')

@section('title', 'Onboarding & KYC')

@section('header')
    <h1 class="text-xl font-bold text-gray-900">Setup Payouts</h1>
@endsection

@section('content')
<div class="mb-6">
    <p class="text-gray-600 mb-2">Before you can create links, tell us where to send your money.</p>
</div>

<div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded shadow-sm">
    <div class="flex">
        <div class="flex-shrink-0">
            <ion-icon name="information-circle" class="text-blue-500 text-xl"></ion-icon>
        </div>
        <div class="ml-3">
            <p class="text-sm text-blue-700">
                For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>
        </div>
    </div>
</div>

<form action="#" method="POST" class="space-y-5">
    <!-- Bank Name -->
    <div>
        <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
        <div class="relative">
            <select id="bank" name="bank" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm border bg-white appearance-none">
                <option value="">Choose a bank...</option>
                <option value="access">Access Bank</option>
                <option value="gtbank">GTBank</option>
                <option value="moniepoint">Moniepoint</option>
                <option value="opay">Opay</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                <ion-icon name="chevron-down-outline"></ion-icon>
            </div>
        </div>
    </div>

    <!-- Account Number -->
    <div>
        <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number (10 digits)</label>
        <input type="text" pattern="\d{10}" id="account_number" name="account_number" placeholder="0123456789" class="block w-full shadow-sm sm:text-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md py-3 px-3 border" maxlength="10">
    </div>

    <!-- Auto-Resolution Label (Simulated) -->
    <div id="account_resolution" class="hidden p-3 bg-green-50 border border-green-200 rounded-md">
        <p class="text-sm text-green-800 flex items-center">
            <ion-icon name="checkmark-circle" class="mr-2"></ion-icon>
            <strong>Resolved: </strong> <span class="ml-1" id="resolved_name">Jane Doe Stores</span>
        </p>
    </div>

    <!-- BVN / NIN (Optional) -->
    <div class="pt-2 border-t border-gray-100">
        <label for="bvn" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN <span class="text-gray-400 font-normal">(Optional but Recommended)</span></label>
        <input type="text" id="bvn" name="bvn" placeholder="11-digit BVN or NIN" class="block w-full shadow-sm sm:text-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md py-3 px-3 border" maxlength="11">
        <p class="mt-1 text-xs text-gray-500">Instantly verifies account holder matches the merchant name.</p>
    </div>

    <!-- Submit Button -->
    <div class="pt-4">
        <button type="button" onclick="simulateConnection()" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Connect Bank Account
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    // Simulate auto-resolution when account number hits 10 digits
    const accInput = document.getElementById('account_number');
    const resolutionDiv = document.getElementById('account_resolution');

    accInput.addEventListener('input', function(e) {
        if(e.target.value.length === 10) {
            resolutionDiv.classList.remove('hidden');
        } else {
            resolutionDiv.classList.add('hidden');
        }
    });

    function simulateConnection() {
        alert("Simulating connection to Paystack to create subaccount...");
        window.location.href = "{{ url('/shopsynch/dashboard') }}";
    }
</script>
@endpush