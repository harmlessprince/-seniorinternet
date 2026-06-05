@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col h-screen" x-data="{
    showCreateModal: false,
    showSuccessModal: false,
    linkType: 'single',
    itemName: '',
    price: '',
    generatedLink: '',
    copied: false,

    generateLink() {
        if(!this.itemName || !this.price) return;
        this.generatedLink = 'shopsyn.ch/p/' + Math.random().toString(36).substr(2, 6);
        this.showCreateModal = false;
        this.showSuccessModal = true;
    },

    copyLink() {
        navigator.clipboard.writeText('https://' + this.generatedLink);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}">
    <!-- Header -->
    <div class="px-6 py-6 bg-white border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
        <div>
            <h1 class="text-xl font-bold text-gray-800">ShopSynch</h1>
            <p class="text-sm text-gray-500">Welcome back, Vendor</p>
        </div>
        <a href="{{ route('shopsynch.settings') }}" class="p-2 text-gray-400 hover:text-gray-600 bg-gray-50 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6 overflow-y-auto pb-24">
        <!-- Balance Card -->
        <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-lg mb-8">
            <p class="text-blue-100 text-sm font-medium mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold">₦45,500</h2>
            <div class="mt-4 flex gap-3">
                <button class="bg-white/20 hover:bg-white/30 text-white text-sm py-2 px-4 rounded-lg font-medium transition">Withdraw</button>
            </div>
        </div>

        <div class="flex justify-between items-end mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <!-- Recent Orders List -->
        <div class="space-y-3">
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Just now • Chinedu Okafor</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦25,000</p>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Nike Joggers</p>
                        <p class="text-xs text-gray-500">2 hours ago • Sarah Mensah</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦12,500</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 left-0 right-0 flex justify-center px-6 pointer-events-none">
        <button
            @click="showCreateModal = true"
            class="pointer-events-auto bg-gray-900 text-white shadow-xl rounded-full py-4 px-6 flex items-center gap-2 hover:bg-black transition-transform transform active:scale-95 w-full justify-center max-w-xs font-bold text-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Payment Link
        </button>
    </div>

    <!-- Create Link Modal -->
    <div x-show="showCreateModal" class="absolute inset-0 z-50 flex flex-col justify-end" x-cloak>
        <div class="absolute inset-0 bg-black/50" @click="showCreateModal = false" x-transition.opacity></div>
        <div class="bg-white rounded-t-3xl w-full max-h-[90vh] overflow-y-auto relative z-10 transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="p-6">
                <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

                <h3 class="text-xl font-bold text-gray-800 mb-6">Create Quick Link</h3>

                <div class="space-y-5">
                    <!-- Type Selector -->
                    <div class="bg-gray-100 p-1 rounded-xl flex text-sm font-medium">
                        <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow text-gray-800' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 rounded-lg transition">Single-Use Invoice</button>
                        <button @click="linkType = 'multi'" :class="linkType === 'multi' ? 'bg-white shadow text-gray-800' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 rounded-lg transition">Reusable Link</button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-xl p-4 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-lg">₦</span>
                            <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-xl py-4 pl-10 pr-4 text-lg font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-between items-center border-t border-gray-100">
                         <div class="flex items-center gap-3 text-blue-600 font-medium">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center border border-blue-100 border-dashed">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <span>Add Photo <span class="text-gray-400 text-xs font-normal">(Optional)</span></span>
                         </div>
                    </div>

                    <button
                        @click="generateLink()"
                        :disabled="!itemName || !price"
                        :class="(!itemName || !price) ? 'bg-gray-300' : 'bg-blue-600 hover:bg-blue-700'"
                        class="w-full text-white font-bold py-4 rounded-xl transition-colors text-lg mt-4 shadow-md">
                        Generate Link
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccessModal" class="absolute inset-0 z-50 flex items-center justify-center p-4" x-cloak>
        <div class="absolute inset-0 bg-black/60" @click="showSuccessModal = false" x-transition.opacity></div>
        <div class="bg-white rounded-2xl w-full max-w-sm p-6 relative z-10 text-center transform transition-all"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="scale-90 opacity-0"
             x-transition:enter-end="scale-100 opacity-100">

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h3 class="text-xl font-bold text-gray-800 mb-2">Link Generated!</h3>
            <p class="text-gray-500 text-sm mb-6">Your payment link is ready to be shared with your customer.</p>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink()" class="text-blue-600 font-bold whitespace-nowrap bg-blue-50 px-3 py-1.5 rounded-lg text-sm hover:bg-blue-100 transition">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" class="text-green-600">Copied!</span>
                </button>
            </div>

            <a :href="'https://wa.me/?text=Pay for ' + itemName + ' here: https://' + generatedLink" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 hover:bg-[#20bd5a] transition mb-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                Share to WhatsApp
            </a>

            <button @click="showSuccessModal = false" class="text-gray-500 font-medium text-sm py-2 px-4 rounded-lg hover:bg-gray-50 transition w-full">Close</button>
        </div>
    </div>
</div>
@endsection
