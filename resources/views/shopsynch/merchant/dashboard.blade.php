@extends('shopsynch.layouts.app')

@section('header_title', 'Dashboard')

@section('header_actions')
<a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
</a>
@endsection

@section('content')
<div class="px-4 py-6 relative min-h-[calc(100vh-80px)]" x-data="dashboardData()">

    <!-- Balance Summary -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-5 text-white shadow-lg mb-8">
        <p class="text-blue-100 text-sm font-medium mb-1">Today's Sales</p>
        <h2 class="text-3xl font-bold mb-4">₦145,000</h2>
        <div class="flex items-center text-sm bg-white/20 rounded-lg px-3 py-2 w-max backdrop-blur-sm">
            <svg class="w-4 h-4 mr-1 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            <span>+12% vs yesterday</span>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="mb-24">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-blue-600 text-sm font-semibold">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl">
                        👟
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">AirForce 1</h4>
                        <p class="text-xs text-gray-500">2 mins ago • Tayo D.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦45,000</p>
                    <span class="inline-block bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded-full mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl">
                        ⌚️
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Rolex Submariner</h4>
                        <p class="text-xs text-gray-500">1 hr ago • Chioma E.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦100,000</p>
                    <span class="inline-block bg-green-100 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded-full mt-1">Paid</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB Create Link -->
    <button @click="showCreateModal = true" class="absolute bottom-6 right-0 left-0 mx-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(37,99,235,0.4)] flex items-center justify-center gap-2 transition-transform transform active:scale-95 z-20">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span class="font-bold text-lg">Create Payment Link</span>
    </button>

    <!-- Create Link Modal Backdrop -->
    <div x-show="showCreateModal" style="display: none;" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-30" x-transition.opacity></div>

    <!-- Create Link Modal Content -->
    <div x-show="showCreateModal" style="display: none;" class="fixed inset-x-0 bottom-0 max-w-md mx-auto bg-white rounded-t-3xl z-40 transform transition-transform" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
        <div class="p-5">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">New Link</h3>
                <button @click="showCreateModal = false" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="generateLink" class="space-y-4">

                <!-- Link Type Toggle -->
                <div class="flex p-1 bg-gray-100 rounded-xl">
                    <button type="button" @click="linkType = 'invoice'" :class="linkType === 'invoice' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all">Single-Use Invoice</button>
                    <button type="button" @click="linkType = 'product'" :class="linkType === 'product' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all">Reusable Link</button>
                </div>

                <!-- Item Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" required placeholder="e.g. AirForce 1 - Size 42" class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3">
                </div>

                <!-- Price & Quantity Row -->
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Price</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold">₦</span>
                            </div>
                            <input type="number" x-model="itemPrice" required placeholder="0.00" class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 pl-8">
                        </div>
                    </div>
                    <div class="w-24">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Qty</label>
                        <input type="number" x-model="itemQty" min="1" required class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 text-center">
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold text-lg rounded-xl px-5 py-4 mt-6">
                    Generate Link
                </button>
            </form>
        </div>
    </div>

    <!-- Success Modal Backdrop -->
    <div x-show="showSuccessModal" style="display: none;" class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-transition.opacity>
        <div class="bg-white rounded-3xl w-full max-w-sm p-6 text-center transform transition-all" @click.away="showSuccessModal = false">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Link Created!</h3>
            <p class="text-gray-500 text-sm mb-6">Your payment link is ready to share.</p>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-3 mb-6 flex items-center justify-between">
                <span class="text-blue-600 font-mono font-medium truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-900 p-2">
                    <svg x-show="!copied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <svg x-show="copied" style="display:none;" class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Hi, please pay for ' + itemName + ' using this link: ' + generatedUrl)" target="_blank" class="w-full bg-[#25D366] text-white font-bold text-base rounded-xl px-5 py-3 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg>
                    Share to WhatsApp
                </a>
                <button @click="showSuccessModal = false" class="w-full bg-gray-100 text-gray-700 font-bold text-base rounded-xl px-5 py-3">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    function dashboardData() {
        return {
            showCreateModal: false,
            showSuccessModal: false,
            linkType: 'invoice',
            itemName: '',
            itemPrice: '',
            itemQty: 1,
            generatedUrl: '',
            copied: false,

            generateLink() {
                // Mock link generation
                const randomId = Math.random().toString(36).substring(2, 8);
                const baseUrl = window.location.origin;
                this.generatedUrl = `${baseUrl}/shopsynch/p/${randomId}`;

                this.showCreateModal = false;
                setTimeout(() => {
                    this.showSuccessModal = true;
                    this.copied = false;
                }, 300);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            }
        }
    }
</script>
@endsection
