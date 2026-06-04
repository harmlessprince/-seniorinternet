@extends('shopsynch.layout')

@section('title', 'Verify Identity')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 mt-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Verify Identity</h1>
        <p class="text-gray-600 text-sm">To ensure the safety of our community, we need to verify that the connected account belongs to you.</p>
    </div>

    <!-- Form -->
    <div class="space-y-6">

        <!-- Verification Method -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Verification Method</label>
            <select class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg appearance-none bg-white">
                <option value="bvn">BVN (Bank Verification Number)</option>
                <option value="nin">NIN (National Identity Number)</option>
            </select>
        </div>

        <!-- ID Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Enter ID Number</label>
            <input
                type="text"
                maxlength="11"
                placeholder="11-digit number"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg"
                pattern="\d*"
            >
        </div>

        <!-- Why we need this -->
        <div class="bg-blue-50 border border-blue-100 p-4 rounded-lg flex items-start">
            <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <p class="text-sm text-blue-800">Your details are encrypted and securely sent directly to the national database for verification. We do not store your BVN/NIN.</p>
        </div>

    </div>

    <!-- Actions -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 flex flex-col space-y-3">
        <a href="{{ route('shopsynch.dashboard') }}" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
            Verify & Continue
        </a>
        <a href="{{ route('shopsynch.dashboard') }}" class="w-full flex justify-center py-3 px-4 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700">
            Skip for now (Limited Features)
        </a>
    </div>
</div>
@endsection
