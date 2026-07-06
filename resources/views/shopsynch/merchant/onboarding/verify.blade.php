@extends('shopsynch.layouts.app')

@section('title', 'Onboarding - Verify Identity')

@section('content')
<div class="flex-grow overflow-y-auto p-6">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4">
            <i class="fa-solid fa-user-check text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold mb-2">Verify Your Identity</h1>
        <p class="text-gray-600 text-sm">Please provide your BVN or NIN to instantly verify the account holder matches the merchant name.</p>
    </div>

    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Select ID Type</label>
            <div class="flex space-x-4">
                <label class="flex-1 border border-gray-300 rounded-lg p-4 cursor-pointer hover:bg-gray-50 flex items-center justify-center">
                    <input type="radio" name="id_type" value="bvn" class="mr-2" checked> BVN
                </label>
                <label class="flex-1 border border-gray-300 rounded-lg p-4 cursor-pointer hover:bg-gray-50 flex items-center justify-center">
                    <input type="radio" name="id_type" value="nin" class="mr-2"> NIN
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Enter ID Number</label>
            <input type="text" placeholder="Enter 11-digit number" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-lg shadow-md hover:bg-blue-700 transition">
            Verify Now
        </button>

        <button class="w-full bg-transparent text-gray-500 font-medium py-2 rounded-lg hover:text-gray-800 transition">
            Skip for now
        </button>
    </div>
</div>
@endsection
