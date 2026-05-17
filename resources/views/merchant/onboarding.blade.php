@extends('layouts.merchant', ['hideNav' => true])

@section('content')
<div class="px-6 py-8">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Connect Your Bank</h1>
        <p class="text-gray-500 text-sm">Where should we send your money?</p>
    </div>

    <form action="/dashboard" method="GET" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border appearance-none bg-white">
                    <option disabled selected>Select your bank</option>
                    <option>GTBank</option>
                    <option>Access Bank</option>
                    <option>Opay</option>
                    <option>Moniepoint</option>
                    <option>First Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                    <i class="fas fa-chevron-down text-sm"></i>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="text" maxlength="10" placeholder="e.g. 0123456789" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg tracking-wider font-mono">

            <!-- Simulated Auto-Resolution -->
            <div class="mt-2 flex items-center text-sm text-green-600 bg-green-50 p-2 rounded-md border border-green-100 hidden" id="resolved-name-container">
                <i class="fas fa-check-circle mr-2"></i>
                <span class="font-medium" id="resolved-name">CHUKWUEMEKA O. ADEBAYO</span>
            </div>
        </div>

        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mt-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-shield-alt text-blue-400 mt-0.5"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-xs font-medium text-blue-800">KYC & Security Disclaimer</h3>
                    <p class="mt-1 text-xs text-blue-600">
                        For compliance and security, your payouts will be matched and sent precisely to the resolved account name. By connecting, you agree to our terms.
                    </p>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
            Connect Bank Account
        </button>
    </form>

    <!-- Optional Verification -->
    <div class="mt-8 text-center">
        <p class="text-sm text-gray-500 mb-3">Want faster payouts?</p>
        <button class="text-blue-600 font-medium text-sm hover:underline flex items-center justify-center w-full">
            <i class="fas fa-id-card mr-2"></i> Verify with BVN / NIN (Optional)
        </button>
    </div>
</div>

<script>
    // Simulate auto-resolution on 10 digits
    document.querySelector('input[type="text"]').addEventListener('input', function(e) {
        if(e.target.value.length === 10) {
            document.getElementById('resolved-name-container').classList.remove('hidden');
        } else {
            document.getElementById('resolved-name-container').classList.add('hidden');
        }
    });
</script>
@endsection