@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('header')
<header class="bg-primary text-white p-4 shadow-md flex justify-between items-center sticky top-0 z-10">
    <div class="font-bold text-xl">ShopSynch</div>
    <div class="flex space-x-3">
        <a href="{{ route('shopsynch.orders') }}" class="p-2 bg-primaryDark rounded-full hover:bg-opacity-80">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="p-2 bg-primaryDark rounded-full hover:bg-opacity-80">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>
</header>
@endsection

@section('content')
<div x-data="dashboardFlow()" class="relative h-full">

    <!-- Main Dashboard Content -->
    <div class="p-6">
        <!-- Summary Card -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200 mb-6">
            <p class="text-sm text-gray-500 font-medium mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold text-gray-900">₦125,000.00</h2>
            <div class="mt-4 flex gap-2">
                <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold w-full">Withdraw</button>
            </div>
        </div>

        <!-- Recent Activity -->
        <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Orders</h3>
        <div class="space-y-4 mb-20">
            <!-- Mock Order -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-green-100 p-2 rounded-full text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Nike AirForce 1</p>
                        <p class="text-xs text-gray-500">2 mins ago • Emeka</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦45,000</p>
                    <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-semibold">New</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-green-100 p-2 rounded-full text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Rolex Submariner Replica</p>
                        <p class="text-xs text-gray-500">1 hr ago • Tobi</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦120,000</p>
                    <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-1 rounded-full font-semibold">Shipped</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Central Create Link FAB (Absolute positioned to stay inside container) -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20">
        <button @click="showForm = true" class="bg-primary hover:bg-primaryDark text-white shadow-xl rounded-full px-6 py-4 flex items-center gap-2 transition duration-200 group">
            <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span class="font-bold text-lg whitespace-nowrap">Create Payment Link</span>
        </button>
    </div>

    <!-- Overlay for Modal -->
    <div x-show="showForm || showSuccess" x-transition.opacity class="absolute inset-0 bg-gray-900 bg-opacity-50 z-30" style="display: none;"></div>

    <!-- Create Link Modal -->
    <div x-show="showForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-40 p-6" style="display: none;">

        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">New Payment Link</h3>
            <button @click="showForm = false" class="text-gray-400 hover:text-gray-600 bg-gray-100 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="space-y-4">
            <!-- Type Selector -->
            <div class="flex bg-gray-100 p-1 rounded-xl">
                <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">Single Invoice</button>
                <button @click="linkType = 'multi'" :class="linkType === 'multi' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">Reusable Link</button>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-gray-50 border">
            </div>

            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-gray-50 border">
                </div>
                <div class="w-1/3" x-show="linkType === 'single'">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Qty</label>
                    <input type="number" x-model="qty" value="1" min="1" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-gray-50 border text-center">
                </div>
            </div>

            <button class="w-full border-2 border-dashed border-gray-300 rounded-xl p-4 text-gray-500 hover:bg-gray-50 hover:text-primary transition flex flex-col items-center justify-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="text-sm font-medium">Add Product Image (Optional)</span>
            </button>

            <button @click="generateLink()" :disabled="!itemName || !price" :class="(!itemName || !price) ? 'opacity-50 cursor-not-allowed' : ''" class="w-full mt-4 bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg">
                Generate Link
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccess" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" class="absolute inset-x-4 top-1/3 bg-white rounded-2xl shadow-2xl z-40 p-6 text-center" style="display: none;">

        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
            <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h3 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h3>
        <p class="text-sm text-gray-500 mb-4">Your payment link is ready to share.</p>

        <div class="bg-gray-100 p-3 rounded-lg flex items-center justify-between mb-6">
            <span class="text-sm font-mono text-gray-800 truncate pr-2" x-text="generatedUrl"></span>
            <button @click="copyLink()" class="text-primary hover:text-primaryDark font-semibold text-sm whitespace-nowrap bg-white px-3 py-1 rounded shadow-sm border border-gray-200">
                <span x-text="copyText"></span>
            </button>
        </div>

        <div class="space-y-3">
            <a :href="'https://wa.me/?text=' + encodeURIComponent('Hello! Please use this link to pay for ' + itemName + ': ' + generatedUrl)" target="_blank" class="w-full flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-3 rounded-xl transition duration-200">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Share to WhatsApp
            </a>
            <button @click="showSuccess = false; showForm = false" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 rounded-xl transition duration-200">
                Done
            </button>
        </div>
    </div>
</div>

<script>
    function dashboardFlow() {
        return {
            showForm: false,
            showSuccess: false,
            linkType: 'single',
            itemName: '',
            price: '',
            qty: 1,
            generatedUrl: '',
            copyText: 'Copy',
            generateLink() {
                // Mock link generation
                const id = Math.random().toString(36).substring(2, 8);
                this.generatedUrl = 'shopsyn.ch/p/' + id;
                this.showForm = false;
                this.showSuccess = true;
                this.copyText = 'Copy';
            },
            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copyText = 'Copied!';
                    setTimeout(() => { this.copyText = 'Copy'; }, 2000);
                });
            }
        }
    }
</script>
@endsection
