@extends('shopsynch.layouts.app')

@section('header')
    <div class="flex items-center space-x-3">
        <a href="{{ route('shopsynch.merchant.onboarding.bank') }}" class="text-gray-500 hover:text-gray-800">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Verify Identity</h1>
    </div>
@endsection

@section('content')
<div x-data="{
        idType: 'bvn',
        idNumber: '',
        loading: false,
        submit() {
            this.loading = true;
            setTimeout(() => {
                window.location.href = '{{ route('shopsynch.merchant.dashboard') }}';
            }, 1000);
        }
    }" class="space-y-6">

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 bg-emerald-100 text-primary rounded-full flex items-center justify-center text-2xl shadow-sm">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
        </div>

        <h2 class="text-xl font-bold text-gray-800 mb-2 text-center">Secure Your Account</h2>
        <p class="text-sm text-gray-500 mb-6 text-center">To keep the platform safe and ensure it's really you, we need a quick verification.</p>

        <form @submit.prevent="submit" class="space-y-5">

            <!-- Toggle Type -->
            <div class="flex p-1 bg-gray-100 rounded-lg">
                <button type="button" @click="idType = 'bvn'" :class="{'bg-white shadow-sm font-semibold': idType === 'bvn', 'text-gray-500': idType !== 'bvn'}" class="flex-1 py-2 rounded-md text-sm transition">BVN</button>
                <button type="button" @click="idType = 'nin'" :class="{'bg-white shadow-sm font-semibold': idType === 'nin', 'text-gray-500': idType !== 'nin'}" class="flex-1 py-2 rounded-md text-sm transition">NIN</button>
            </div>

            <!-- ID Input -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" x-text="idType === 'bvn' ? 'Bank Verification Number (11 Digits)' : 'National Identity Number (11 Digits)'"></label>
                <input type="text" x-model="idNumber" maxlength="11" placeholder="Enter 11 digits" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50" required>
            </div>

            <div class="text-xs text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-200">
                <i class="fa-solid fa-lock text-gray-400 mr-1"></i> Your data is encrypted and only used to verify your name matches your bank account.
            </div>

            <button type="submit" :disabled="idNumber.length !== 11 || loading" :class="{'opacity-50 cursor-not-allowed': idNumber.length !== 11 || loading}" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 mt-4 text-lg flex items-center justify-center">
                <span x-show="!loading">Verify Identity</span>
                <span x-show="loading"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Verifying...</span>
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-sm text-gray-400 hover:text-gray-600 underline">Skip for now</a>
            </div>
        </form>
    </div>

</div>
@endsection
