@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col px-6 py-8" x-data="{ step: 1, accountNo: '', resolvedName: '', verifying: false }">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
        <p class="text-sm text-gray-500 mt-1">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" class="flex-grow flex flex-col space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
            <select class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all">
                <option>Select your bank</option>
                <option>GTBank</option>
                <option>Access Bank</option>
                <option>Opay</option>
                <option>Moniepoint</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
            <input type="text" x-model="accountNo" @input="if(accountNo.length === 10) { verifying = true; setTimeout(() => { resolvedName = 'JOHN DOE BUSINESS ENTERPRISE'; verifying = false; }, 1000); }" placeholder="0123456789" maxlength="10" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all text-lg tracking-widest">
        </div>

        <!-- Resolution Status -->
        <div class="min-h-[60px]">
            <template x-if="verifying">
                <div class="flex items-center text-blue-600 text-sm">
                    <i class="fas fa-circle-notch fa-spin mr-2"></i> Verifying account...
                </div>
            </template>
            <template x-if="resolvedName && !verifying">
                <div class="bg-green-50 text-green-800 p-3 rounded-lg border border-green-200 text-sm font-medium flex items-center">
                    <i class="fas fa-check-circle mr-2 text-green-500"></i>
                    <span x-text="resolvedName"></span>
                </div>
            </template>
        </div>

        <div class="mt-auto pt-6">
            <p class="text-xs text-gray-500 text-center mb-4"><i class="fas fa-lock mr-1"></i> For compliance and security, your payouts will be matched and sent precisely to <span x-text="resolvedName ? resolvedName : 'this account'" class="font-semibold"></span>.</p>
            <button @click="if(resolvedName) step = 2" :class="{'opacity-50 cursor-not-allowed': !resolvedName}" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all flex justify-center items-center">
                Connect Bank Account <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-cloak class="flex-grow flex flex-col space-y-6">
        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 mb-4">
            <h3 class="text-blue-800 font-medium mb-1"><i class="fas fa-shield-alt mr-2"></i> Almost done!</h3>
            <p class="text-sm text-blue-600">Quickly verify your identity to remove all limits on your account.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">BVN or NIN (Optional)</label>
            <input type="text" placeholder="Enter your 11-digit number" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all">
        </div>

        <div class="mt-auto pt-6 space-y-3">
            <button onclick="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all">
                Complete Setup
            </button>
            <button onclick="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-white text-gray-600 font-medium py-4 rounded-xl border border-gray-200 hover:bg-gray-50 transition-all">
                Skip for now
            </button>
        </div>
    </div>
</div>
@endsection