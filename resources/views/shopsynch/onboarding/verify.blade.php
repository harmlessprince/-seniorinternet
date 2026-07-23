@extends('shopsynch.layouts.main')

@section('title', 'Verify Identity')

@section('header')
    <a href="{{ route('shopsynch.onboarding.bank') }}" class="text-gray-500 hover:text-gray-900">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Verify Identity</h1>
    <div class="w-6"></div> <!-- Spacer for centering -->
@endsection

@section('main_classes', 'bg-gray-50 p-4')

@section('content')
<div class="mt-4">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-shield-halved text-2xl"></i>
            </div>
            <h2 class="text-lg font-bold text-gray-800">Secure Your Account</h2>
            <p class="text-gray-500 text-sm mt-2">Please provide your BVN or NIN to verify your identity. We use this to prevent fraud.</p>
        </div>

        <form action="{{ route('shopsynch.dashboard') }}" method="GET">
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" placeholder="Enter 11 digit number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 text-lg tracking-wider">
                <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-lock text-gray-400 mr-1"></i> Your information is encrypted and secure.</p>
            </div>

            <button type="submit" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-colors text-lg">
                Verify Identity
            </button>

            <div class="mt-4 text-center">
                 <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 text-sm font-medium hover:text-black">Skip for now</a>
            </div>
        </form>
    </div>
</div>
@endsection
