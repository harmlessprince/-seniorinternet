@extends('shopsynch.layout')

@section('title', 'Link Created - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 items-center justify-center text-center bg-white" x-data="successState()">

    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
        <i class="fas fa-check text-4xl text-green-500"></i>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h1>
    <p class="text-gray-500 mb-8">Your payment link is ready to be shared with your customer.</p>

    <!-- The Link Box -->
    <div class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 mb-8 flex items-center justify-between">
        <span class="text-gray-800 font-medium truncate mr-4">shopsyn.ch/p/xyz123</span>
        <button @click="copyLink" class="text-blue-600 hover:text-blue-800 focus:outline-none flex-shrink-0">
            <span x-show="!copied"><i class="far fa-copy text-xl"></i></span>
            <span x-show="copied" class="text-green-500 font-medium text-sm flex items-center"><i class="fas fa-check mr-1"></i> Copied</span>
        </button>
    </div>

    <!-- Actions -->
    <div class="w-full space-y-4">
        <button class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-base font-bold text-white bg-green-500 hover:bg-green-600 focus:outline-none transition-colors">
            <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
        </button>

        <button onclick="window.location.href='/shopsynch/dashboard'" class="w-full flex justify-center items-center py-4 px-4 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-colors">
            Back to Dashboard
        </button>
    </div>
</div>

<script>
    function successState() {
        return {
            copied: false,
            copyLink() {
                // In a real app, use navigator.clipboard.writeText
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }
    }
</script>
@endsection