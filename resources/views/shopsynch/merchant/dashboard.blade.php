@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col h-full relative" x-data="{
    view: 'home', // home, form, success
    linkType: 'single', // single, reusable
    itemName: '',
    price: '',
    quantity: 1,
    generatedLink: '',
    copySuccess: false,

    generateLink() {
        if(this.itemName && this.price) {
            this.generatedLink = 'shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
            this.view = 'success';
        }
    },

    copyToClipboard() {
        navigator.clipboard.writeText(this.generatedLink).then(() => {
            this.copySuccess = true;
            setTimeout(() => this.copySuccess = false, 2000);
        });
    },

    shareToWhatsApp() {
        const text = encodeURIComponent(`Pay for ${this.itemName} here: ${this.generatedLink}`);
        window.open(`https://wa.me/?text=${text}`, '_blank');
    }
}">

    <!-- Top Navigation -->
    <div class="bg-white px-6 py-4 border-b border-gray-200 flex justify-between items-center z-10 sticky top-0">
        <div class="font-bold text-xl text-gray-900 tracking-tight">ShopSynch</div>
        <div class="flex space-x-4">
            <a href="{{ route('shopsynch.orders') }}" class="text-gray-500 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </a>
            <a href="{{ route('shopsynch.settings.delivery') }}" class="text-gray-500 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
    </div>

    <!-- View: Home (Dashboard) -->
    <div x-show="view === 'home'" class="flex-1 overflow-y-auto p-6 pb-24" x-transition>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Orders</h2>

        <div class="space-y-3">
            <!-- Mock Order Card -->
            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-medium text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">2 mins ago • Adebayo O.</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦45,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-medium text-gray-900">iPhone 13 Pro Case</p>
                    <p class="text-sm text-gray-500">1 hr ago • Sarah M.</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦8,500</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Paid</span>
                </div>
            </div>
        </div>

        <!-- FAB for Create Link -->
        <button @click="view = 'form'" class="absolute bottom-6 right-6 bg-blue-600 text-white rounded-full p-4 shadow-xl hover:bg-blue-700 transition-transform transform hover:scale-105 z-20 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>

    <!-- View: Create Quick Link Form -->
    <div x-show="view === 'form'" class="flex-1 overflow-y-auto bg-white p-6" style="display: none;" x-transition>
        <div class="flex items-center mb-6">
            <button @click="view = 'home'" class="text-gray-500 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </button>
            <h2 class="text-xl font-bold text-gray-900">Create Payment Link</h2>
        </div>

        <div class="space-y-6">
            <!-- Type Selector -->
            <div class="flex bg-gray-100 p-1 rounded-xl">
                <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors">Single-Use Invoice</button>
                <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors">Reusable Link</button>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-lg">₦</span>
                    </div>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                </div>
            </div>

            <div x-show="linkType === 'single'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-32">
                    <button @click="quantity > 1 ? quantity-- : null" class="px-4 py-3 bg-gray-50 text-gray-600 hover:bg-gray-100 border-r border-gray-300">-</button>
                    <input type="number" x-model="quantity" readonly class="w-full text-center py-3 bg-white outline-none font-medium">
                    <button @click="quantity++" class="px-4 py-3 bg-gray-50 text-gray-600 hover:bg-gray-100 border-l border-gray-300">+</button>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 border-dashed">
                <button class="w-full py-4 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 font-medium flex flex-col items-center justify-center hover:bg-gray-50 hover:border-blue-300 hover:text-blue-600 transition-colors">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Add Photo (Optional)</span>
                </button>
            </div>

            <div class="pt-6 mt-auto">
                <button @click="generateLink()" :disabled="!itemName || !price" :class="itemName && price ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-300 cursor-not-allowed'" class="w-full text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg">
                    Generate Link
                </button>
            </div>
        </div>
    </div>

    <!-- View: Success Modal/Drawer overlay -->
    <div x-show="view === 'success'" class="absolute inset-0 bg-gray-900 bg-opacity-50 z-30 flex flex-col justify-end" style="display: none;" x-transition.opacity>
        <div class="bg-white rounded-t-3xl p-6 shadow-2xl transform transition-transform" @click.away="view = 'home'">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Link Generated!</h3>
                <p class="text-gray-500 text-sm mt-1">Share this with your customer to get paid.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 relative">
                <p class="text-center font-mono text-blue-600 text-lg select-all truncate px-8" x-text="generatedLink"></p>
                <button @click="copyToClipboard()" class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-gray-400 hover:text-gray-600">
                    <svg x-show="!copySuccess" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <svg x-show="copySuccess" class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </button>
            </div>

            <div class="space-y-3">
                <button @click="shareToWhatsApp()" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg flex justify-center items-center">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    Share to WhatsApp
                </button>
                <button @click="view = 'home'; itemName = ''; price = '';" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-4 rounded-xl shadow-sm hover:bg-gray-50 transition-colors text-lg">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
