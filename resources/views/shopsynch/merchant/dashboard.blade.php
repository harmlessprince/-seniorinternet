@extends('shopsynch.layout')

@section('title', 'Merchant Dashboard')

@section('content')
<!-- Header -->
<div class="bg-blue-600 text-white p-6 pb-12 rounded-b-3xl shadow-md">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Welcome, Vendor</h1>
            <p class="text-blue-200 text-sm">Dashboard</p>
        </div>
        <div class="bg-blue-700 p-2 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
    </div>
    <div>
        <p class="text-blue-100 text-sm mb-1">Total Earnings</p>
        <h2 class="text-4xl font-bold">₦250,000</h2>
    </div>
</div>

<div class="px-4 -mt-6">
    <!-- Main Action Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8 transform hover:scale-105 transition-transform duration-200">
        <button onclick="document.getElementById('linkModal').classList.remove('hidden')" class="w-full flex flex-col items-center justify-center py-4">
            <div class="bg-blue-100 text-blue-600 p-4 rounded-full mb-3 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Create Payment Link</h3>
            <p class="text-gray-500 text-sm mt-1">Generate a secure link in seconds</p>
        </button>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4 px-2">
            <h3 class="text-xl font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-blue-600 text-sm font-semibold">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-green-100 p-2 rounded-lg text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</p>
                        <p class="text-gray-500 text-sm">Chinedu Okafor • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦45,000</p>
                    <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-semibold mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-lg">Samsung S21 Case</p>
                        <p class="text-gray-500 text-sm">Aisha Bello • 1 hour ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦5,000</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-semibold mt-1">Shipped</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Link Form Modal (Hidden by default) -->
<div id="linkModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex flex-col justify-end">
    <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl p-6 shadow-2xl relative">
        <button onclick="document.getElementById('linkModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Quick Link</h2>

        <form>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                <div class="flex space-x-4">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="link_type" class="peer sr-only" checked>
                        <div class="p-3 text-center border-2 border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 font-semibold text-gray-600 peer-checked:text-blue-700">Single-Use</div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="link_type" class="peer sr-only">
                        <div class="p-3 text-center border-2 border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 font-semibold text-gray-600 peer-checked:text-blue-700">Reusable</div>
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" placeholder="e.g., AirForce 1 - Size 42" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>

            <div class="flex space-x-4 mb-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3.5 text-gray-500 text-lg font-bold">₦</span>
                        <input type="number" placeholder="0.00" class="w-full pl-8 text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    </div>
                </div>
                <div class="w-1/3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                    <input type="number" value="1" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50 text-center">
                </div>
            </div>

            <div class="mb-6">
                <button type="button" class="w-full border-2 border-dashed border-gray-300 p-4 rounded-lg text-gray-500 font-medium hover:bg-gray-50 flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Add Image (Optional)</span>
                </button>
            </div>

            <button type="button" onclick="document.getElementById('linkModal').classList.add('hidden'); document.getElementById('successModal').classList.remove('hidden')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg py-4 rounded-xl shadow-md">
                Generate Link
            </button>
        </form>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex flex-col justify-end">
    <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl p-6 shadow-2xl text-center">
        <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-2xl font-bold mb-2 text-gray-800">Link Generated!</h2>
        <p class="text-gray-500 mb-6">Your payment link is ready to share.</p>

        <div class="bg-gray-100 p-4 rounded-lg mb-6 flex items-center justify-between">
            <span class="font-mono text-blue-600 font-semibold truncate mr-2">shopsyn.ch/p/xyz123</span>
            <button class="bg-blue-600 text-white px-3 py-1 rounded text-sm font-bold shadow-sm">Copy</button>
        </div>

        <button onclick="document.getElementById('successModal').classList.add('hidden')" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold text-lg py-4 rounded-xl shadow-md flex items-center justify-center space-x-2">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span>Share to WhatsApp</span>
        </button>
        <button onclick="document.getElementById('successModal').classList.add('hidden')" class="mt-4 text-gray-500 font-medium text-sm w-full py-2">Close</button>
    </div>
</div>

<!-- Bottom Navigation Bar -->
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around items-center p-3 pb-6 rounded-b-3xl">
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-semibold">Home</span>
    </a>
    <a href="{{ route('shopsynch.merchant.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        <span class="text-xs font-semibold">Orders</span>
    </a>
    <a href="{{ route('shopsynch.merchant.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-semibold">Settings</span>
    </a>
</div>
@endsection
