@extends('shopsynch.layout')

@section('title', 'Link Created')

@section('content')
<div class="h-full bg-white flex flex-col justify-center items-center p-6 text-center">

    <!-- Success Icon -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Link Generated!</h1>
    <p class="text-gray-600 mb-8 text-lg">Your smart order link is ready to share.</p>

    <!-- Link Display Box -->
    <div class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 mb-8 flex items-center justify-between">
        <span class="text-gray-800 font-medium truncate mr-4">shopsyn.ch/p/xyz123</span>
        <button class="text-blue-600 font-bold hover:text-blue-800 focus:outline-none" onclick="alert('Copied to clipboard!')">
            Copy
        </button>
    </div>

    <!-- Action Buttons -->
    <div class="w-full space-y-4">
        <a href="#" class="flex items-center justify-center w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl shadow-md text-lg transition duration-150">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.383 0 0 5.383 0 12.031c0 2.64.848 5.105 2.33 7.098L.556 24l5.053-1.748c1.884 1.34 4.195 2.128 6.69 2.128 6.648 0 12.031-5.383 12.031-12.031C24.33 5.383 18.947 0 12.031 0zm0 22.378c-2.222 0-4.32-.705-6.046-1.92l-.434-.286-3.003 1.04.81-2.905-.316-.494C1.868 15.938 1.157 14.048 1.157 12.03 1.157 6.027 6.027 1.157 12.03 1.157c6.002 0 10.873 4.87 10.873 10.874 0 6.002-4.87 10.873-10.873 10.873zM18.01 15.4c-.33-.165-1.94-.962-2.242-1.074-.302-.112-.523-.165-.742.165-.22.33-.852 1.074-1.045 1.293-.192.22-.385.247-.715.082-.33-.165-1.385-.512-2.637-1.632-.97-.872-1.625-1.948-1.817-2.278-.192-.33-.02-.508.145-.672.15-.148.33-.385.495-.578.165-.192.22-.33.33-.55.11-.22.055-.412-.027-.578-.083-.165-.742-1.8-1.018-2.46-.27-.645-.544-.558-.742-.568-.192-.01-.412-.01-.632-.01-.22 0-.578.082-.88.412-.302.33-1.155 1.128-1.155 2.75 0 1.623 1.182 3.19 1.348 3.41.165.22 2.32 3.55 5.62 4.975.786.338 1.4.54 1.88.69.79.25 1.51.215 2.078.13.636-.096 1.94-.792 2.215-1.558.275-.765.275-1.42.192-1.558-.083-.138-.302-.22-.632-.385z"/></svg>
            Share directly to WhatsApp
        </a>
        <a href="/shopsynch/dashboard" class="block w-full bg-white border-2 border-gray-200 text-gray-700 font-bold py-4 rounded-xl shadow-sm text-lg hover:bg-gray-50 transition duration-150">
            Back to Dashboard
        </a>
    </div>
</div>
@endsection
