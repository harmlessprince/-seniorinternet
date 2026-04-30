@extends('layouts.shopsynch')

@section('content')
<div class="p-6 h-full flex flex-col justify-center min-h-screen bg-white">
    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">ShopSynch</h1>
        <p class="text-sm text-gray-500">Get paid directly to your bank account.</p>
    </div>

    <!-- Step 1: Bank Details Collection -->
    <div id="step-1" class="space-y-6 transition-all duration-300">
        <div>
            <h2 class="text-xl font-semibold mb-1">Where should we send your money?</h2>
            <p class="text-sm text-gray-500 mb-6">Connect your bank account to receive payouts instantly.</p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <div class="relative">
                    <select class="w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm rounded-lg border appearance-none bg-white">
                        <option value="" disabled selected>Select Bank</option>
                        <option value="gtb">Guaranty Trust Bank</option>
                        <option value="access">Access Bank</option>
                        <option value="opay">Opay</option>
                        <option value="moniepoint">Moniepoint</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" maxlength="10" placeholder="e.g. 0123456789" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" oninput="resolveAccount(this.value)">
            </div>

            <!-- Auto-Resolution Label (Hidden by default) -->
            <div id="resolved-account" class="hidden p-3 bg-green-50 rounded-lg border border-green-100 flex items-start space-x-3">
                <i class="fa-solid fa-check-circle text-green-600 mt-0.5"></i>
                <div>
                    <p class="text-sm font-medium text-green-800">Account verified</p>
                    <p class="text-xs text-green-700">Oluwaseun Adeyemi</p>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100">
            <p class="text-xs text-gray-500 text-center mb-4 flex items-center justify-center">
                <i class="fa-solid fa-shield-halved mr-1.5 text-gray-400"></i>
                For compliance and security, your payouts will be matched and sent precisely to the resolved account name.
            </p>
            <button onclick="nextStep()" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Simple Verification (Initially Hidden) -->
    <div id="step-2" class="hidden space-y-6 transition-all duration-300">
        <button onclick="prevStep()" class="text-gray-500 mb-4 hover:text-gray-900">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back
        </button>

        <div>
            <h2 class="text-xl font-semibold mb-1">One last step</h2>
            <p class="text-sm text-gray-500 mb-6">Verify your identity to unlock instant payouts.</p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" placeholder="Enter your 11-digit number" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
            </div>
            <p class="text-xs text-gray-500">
                Your information is encrypted and securely transmitted. We do not store this data.
            </p>
        </div>

        <div class="pt-6">
            <a href="{{ route('dashboard') }}" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
                Complete Verification
            </a>
            <div class="mt-4 text-center">
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">Skip for now</a>
            </div>
        </div>
    </div>
</div>

<script>
    function resolveAccount(val) {
        const resolvedEl = document.getElementById('resolved-account');
        if (val.length === 10) {
            resolvedEl.classList.remove('hidden');
        } else {
            resolvedEl.classList.add('hidden');
        }
    }

    function nextStep() {
        document.getElementById('step-1').classList.add('hidden');
        document.getElementById('step-2').classList.remove('hidden');
    }

    function prevStep() {
        document.getElementById('step-2').classList.add('hidden');
        document.getElementById('step-1').classList.remove('hidden');
    }
</script>
@endsection
