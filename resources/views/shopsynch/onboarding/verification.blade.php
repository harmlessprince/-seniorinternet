@extends('shopsynch.layout')

@section('title', 'Verify Identity')

@section('header')
    <div class="flex items-center">
        <a href="#" class="text-gray-500 hover:text-gray-700 mr-3">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Verify Identity</h1>
    </div>
@endsection

@section('content')
<div class="mt-4">
    <div class="mb-6">
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
            <i class="fa-solid fa-id-card text-blue-600 text-xl"></i>
        </div>
        <h2 class="text-lg font-semibold text-gray-800">Secure your account</h2>
        <p class="text-sm text-gray-500 mt-1">To ensure the safety of your funds, please verify your identity matching the connected bank account.</p>
    </div>

    <form action="#" method="POST" class="space-y-5">
        <div>
            <label for="verification_type" class="block text-sm font-medium text-gray-700 mb-1">Verification Method</label>
            <select id="verification_type" name="verification_type" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border shadow-sm bg-white" required>
                <option value="bvn">Bank Verification Number (BVN)</option>
                <option value="nin">National Identity Number (NIN)</option>
            </select>
        </div>

        <div>
            <label for="id_number" class="block text-sm font-medium text-gray-700 mb-1">Enter BVN / NIN</label>
            <input type="text" id="id_number" name="id_number" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-lg tracking-widest" placeholder="11 Digits" required>
            <p class="mt-1 text-xs text-gray-500">Your details are encrypted and securely sent directly to verification partners.</p>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Verify Identity
            </button>

            <div class="mt-4 text-center">
                <a href="#" class="text-sm text-gray-500 font-medium hover:text-gray-700">Skip for now (Not Recommended)</a>
            </div>
        </div>
    </form>
</div>
@endsection
