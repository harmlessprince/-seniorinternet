@extends('shopsynch.layouts.main')

@section('title', 'Link Generated')

@section('header')
    <!-- Empty header to allow full content focus -->
    <div class="flex-1"></div>
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 font-medium">Done</a>
@endsection

@section('main_classes', 'bg-white flex flex-col items-center justify-center')

@section('content')
<div class="p-6 w-full max-w-sm mx-auto text-center" x-data="{ copied: false, copyLink() { navigator.clipboard.writeText('shopsyn.ch/p/xyz123'); this.copied = true; setTimeout(() => this.copied = false, 2000); } }">

    <div class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fa-solid fa-check text-4xl"></i>
    </div>

    <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h2>
    <p class="text-gray-500 mb-8">Your payment link is ready to share with your customer.</p>

    <!-- Link Display -->
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 flex items-center justify-between">
        <span class="text-black font-semibold truncate mr-2 select-all">shopsyn.ch/p/xyz123</span>
        <button @click="copyLink" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" :class="copied ? 'text-green-600' : ''">
            <template x-if="!copied"><i class="fa-regular fa-copy text-xl"></i></template>
            <template x-if="copied"><i class="fa-solid fa-check-double text-xl"></i></template>
        </button>
    </div>

    <div x-show="copied" x-transition class="text-green-600 text-sm font-bold mb-6 h-5">
        Copied to clipboard!
    </div>
    <div x-show="!copied" class="h-5 mb-6"></div> <!-- Spacer -->

    <!-- Actions -->
    <div class="space-y-4 w-full">
        <a href="https://wa.me/?text=Hi%2C%20here%20is%20the%20link%20to%20pay%20for%20your%20order%3A%20https%3A%2F%2Fshopsyn.ch%2Fp%2Fxyz123" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-md hover:bg-[#20bd5a] transition text-lg flex justify-center items-center">
            <i class="fa-brands fa-whatsapp text-2xl mr-2"></i> Share on WhatsApp
        </a>

        <a href="{{ route('shopsynch.link.create') }}" class="w-full bg-white text-gray-700 font-bold py-4 rounded-xl border border-gray-200 hover:bg-gray-50 transition text-lg flex justify-center items-center">
            Create Another Link
        </a>
    </div>
</div>
@endsection
