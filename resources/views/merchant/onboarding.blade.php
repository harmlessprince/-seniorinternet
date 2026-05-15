@extends('layouts.shopsynch')

@section('title', '| Setup Payouts')

@section('content')
<div class="px-6 py-8">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Setup Payouts</h1>
        <p class="text-gray-500 mt-2 text-sm">Where should we send your money?</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">1. Bank Details</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 p-3 bg-gray-50 border">
                    <option>Select Bank</option>
                    <option>GTBank</option>
                    <option>Access Bank</option>
                    <option>Opay</option>
                    <option>Moniepoint</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" placeholder="0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 p-3 bg-gray-50 border" maxlength="10">
            </div>

            <!-- Auto-resolution mockup -->
            <div class="bg-green-50 text-green-800 p-3 rounded-lg text-sm flex items-center border border-green-100">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>John Doe (Resolved)</span>
            </div>

            <p class="text-xs text-gray-500 italic mt-1">For compliance and security, your payouts will be matched and sent precisely to the resolved name above.</p>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">2. Verification (Recommended)</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
            <input type="text" placeholder="Enter 11-digit BVN/NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 p-3 bg-gray-50 border">
        </div>
    </div>

    <!-- Action -->
    <button class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95">
        Connect Bank Account
    </button>
</div>
@endsection