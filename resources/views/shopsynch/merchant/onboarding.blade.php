@extends('shopsynch.layout')

@section('title', 'ShopSynch - Onboarding')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Setup Payouts</h1>
@endsection

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Welcome to ShopSynch</h2>
        <p class="text-gray-500 text-sm mt-1">Let's set up where we should send your money.</p>
    </div>

    <!-- Progress Indicator -->
    <div class="flex items-center mb-8">
        <div id="step1-indicator" class="h-2 flex-1 bg-green-500 rounded-l-full"></div>
        <div class="w-1 bg-white"></div>
        <div id="step2-indicator" class="h-2 flex-1 bg-gray-200 rounded-r-full transition-colors duration-300"></div>
    </div>

    <!-- Step 1: Bank Details -->
    <div id="step1-form">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border">
                    <option value="" disabled selected>Select your bank</option>
                    <option value="gtbank">GTBank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">Opay</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" id="account-number" maxlength="10" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border">
            </div>

            <!-- Auto-resolution result (Mocked) -->
            <div id="account-resolution" class="hidden bg-green-50 border border-green-200 rounded-lg p-3 flex items-center">
                <i class="fa-solid fa-circle-check text-green-500 mr-2"></i>
                <span class="text-sm font-medium text-green-800" id="resolved-name">ADEBAYO JOHN DOE</span>
            </div>

            <div class="bg-blue-50 p-3 rounded-lg flex items-start text-xs text-blue-800">
                <i class="fa-solid fa-circle-info mt-0.5 mr-2"></i>
                <p>For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
            </div>
        </div>

        <button onclick="goToStep2()" class="w-full mt-8 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: KYC Verification -->
    <div id="step2-form" class="hidden">
        <div class="space-y-5">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-shield-halved text-2xl text-green-600"></i>
                </div>
                <h3 class="font-bold text-lg">Identity Verification</h3>
                <p class="text-gray-500 text-sm mt-1">To ensure you are the rightful owner of the account <span class="font-semibold text-gray-700">ADEBAYO JOHN DOE</span>.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Verification Method</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="border rounded-lg p-3 flex items-center cursor-pointer border-green-500 bg-green-50">
                        <input type="radio" name="kyc_type" value="bvn" checked class="text-green-600 focus:ring-green-500 mr-2">
                        <span class="text-sm font-medium">BVN</span>
                    </label>
                    <label class="border rounded-lg p-3 flex items-center cursor-pointer border-gray-200 hover:bg-gray-50">
                        <input type="radio" name="kyc_type" value="nin" class="text-green-600 focus:ring-green-500 mr-2">
                        <span class="text-sm font-medium">NIN</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Enter your ID Number</label>
                <input type="password" placeholder="11 digits" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border">
                <p class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-lock mr-1"></i> Your data is encrypted and secure.</p>
            </div>
        </div>

        <div class="mt-8 flex gap-3">
            <button onclick="goToStep1()" class="w-1/3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 px-4 rounded-xl transition-colors">
                Back
            </button>
            <a href="/merchant/dashboard" class="w-2/3 bg-gray-900 hover:bg-black text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors text-center block">
                Verify & Finish
            </a>
        </div>
        <div class="mt-4 text-center">
            <a href="/merchant/dashboard" class="text-gray-400 text-sm hover:text-gray-600 underline">Skip for now</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Mock auto-resolution
    document.getElementById('account-number').addEventListener('input', function(e) {
        if(e.target.value.length === 10) {
            document.getElementById('account-resolution').classList.remove('hidden');
        } else {
            document.getElementById('account-resolution').classList.add('hidden');
        }
    });

    function goToStep2() {
        document.getElementById('step1-form').classList.add('hidden');
        document.getElementById('step2-form').classList.remove('hidden');
        document.getElementById('step2-indicator').classList.remove('bg-gray-200');
        document.getElementById('step2-indicator').classList.add('bg-green-500');
    }

    function goToStep1() {
        document.getElementById('step2-form').classList.add('hidden');
        document.getElementById('step1-form').classList.remove('hidden');
        document.getElementById('step2-indicator').classList.remove('bg-green-500');
        document.getElementById('step2-indicator').classList.add('bg-gray-200');
    }
</script>
@endsection