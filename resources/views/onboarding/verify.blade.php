@extends('layouts.shopsynch')

@section('content')
<div class="flex-1 p-6 flex flex-col justify-center">
    <!-- Back Button -->
    <a href="{{ route('onboarding.bank') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 mb-6">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back
    </a>

    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Verify Identity</h1>
        <p class="text-gray-500 text-sm">We need to verify that you own this account. This keeps your money safe.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">

        <form action="{{ route('dashboard') }}" method="GET" class="space-y-5">
            <div>
                <label for="bvn_nin" class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" id="bvn_nin" name="bvn_nin" placeholder="Enter your 11-digit BVN or NIN" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50 text-lg text-center tracking-widest">
            </div>

            <div class="flex items-center justify-center space-x-2 text-sm text-gray-500 mt-4 mb-4">
                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <span>Your data is encrypted and secure</span>
            </div>

            <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors">
                Verify & Finish Setup
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium">Skip for now (Not Recommended)</a>
            </div>
        </form>
    </div>
</div>
@endsection
