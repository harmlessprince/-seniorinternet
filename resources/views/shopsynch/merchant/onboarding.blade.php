@extends('shopsynch.layout')

@section('title', 'Onboarding')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 mt-4">
        <h1 class="text-2xl font-bold text-gray-900">Welcome to ShopSynch!</h1>
        <p class="text-sm text-gray-500 mt-2">Let's set up your payouts before you start selling.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div id="step-1" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm mr-3">1</div>
            <h2 class="text-lg font-semibold text-gray-800">Bank Details</h2>
        </div>

        <form id="bankForm" onsubmit="event.preventDefault(); proceedToStep2();">
            <div class="mb-4">
                <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select id="bank" name="bank" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                    <option value="" disabled selected>Select your bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="account" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" id="account" name="account" maxlength="10" placeholder="0123456789" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" oninput="resolveAccount(this.value)" required>
            </div>

            <!-- Auto-resolved Account Name Mockup -->
            <div id="resolvedNameContainer" class="hidden mb-4 p-3 bg-green-50 border border-green-200 rounded-lg flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span id="resolvedName" class="text-sm font-medium text-green-800">John Doe</span>
            </div>

            <p class="text-xs text-gray-500 mb-6 bg-gray-50 p-2 rounded border border-gray-100">
                <span class="font-semibold">KYC Disclaimer:</span> For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>

            <button type="submit" id="btnStep1" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-150 ease-in-out opacity-50 cursor-not-allowed" disabled>
                Connect Bank Account
            </button>
        </form>
    </div>

    <!-- Step 2: Verification (Optional) -->
    <div id="step-2" class="hidden bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm mr-3">2</div>
            <h2 class="text-lg font-semibold text-gray-800">Identity Verification</h2>
        </div>
        <p class="text-sm text-gray-600 mb-4">Recommended: Verify your identity to remove payout limits.</p>

        <form action="/shopsynch/dashboard" method="GET">
            <div class="mb-4">
                <label for="verification" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" id="verification" name="verification" placeholder="Enter your 11-digit BVN or NIN" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-150 ease-in-out mb-3">
                Verify Identity
            </button>
            <a href="/shopsynch/dashboard" class="block w-full text-center text-sm text-gray-500 hover:text-gray-700 py-2">
                Skip for now
            </a>
        </form>
    </div>
</div>

<script>
    function resolveAccount(val) {
        const container = document.getElementById('resolvedNameContainer');
        const nameSpan = document.getElementById('resolvedName');
        const btn = document.getElementById('btnStep1');

        // Mock resolving logic when 10 digits are typed
        if(val.length === 10) {
            // Mock API delay
            container.classList.remove('hidden');
            container.classList.add('animate-pulse');
            nameSpan.innerText = "Resolving...";

            setTimeout(() => {
                container.classList.remove('animate-pulse');
                nameSpan.innerText = "Chukwuemeka Okon"; // Mock name
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }, 800);
        } else {
            container.classList.add('hidden');
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    function proceedToStep2() {
        document.getElementById('step-1').classList.add('opacity-50', 'pointer-events-none');
        const step2 = document.getElementById('step-2');
        step2.classList.remove('hidden');
        step2.scrollIntoView({ behavior: 'smooth' });
    }
</script>
@endsection