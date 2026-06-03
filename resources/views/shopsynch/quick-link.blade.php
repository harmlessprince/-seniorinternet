@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<div class="flex-1 flex flex-col relative" x-data="{
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        showSuccessModal: false,
        generatedLink: 'shopsyn.ch/p/xyz123',
        copied: false,

        generateLink() {
            // Simulate API Call
            setTimeout(() => {
                this.showSuccessModal = true;
            }, 500);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedLink);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    }">

    <!-- Header -->
    <div class="bg-white p-4 border-b flex items-center shadow-sm">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-600 hover:text-black">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form -->
    <div class="p-6 flex-1 bg-gray-50">
        <form @submit.prevent="generateLink" class="space-y-6">

            <!-- Type Selector -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                <div class="flex p-1 bg-gray-200 rounded-lg">
                    <button type="button" @click="linkType = 'single'" :class="{'bg-white shadow-sm text-black': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-medium rounded-md transition-colors">
                        Single-Use Invoice
                    </button>
                    <button type="button" @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-black': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-medium rounded-md transition-colors">
                        Reusable Product Link
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2" x-show="linkType === 'single'">Best for sending to one specific customer in DM.</p>
                <p class="text-xs text-gray-500 mt-2" x-show="linkType === 'reusable'" x-cloak>Best for adding to your Instagram/WhatsApp bio.</p>
            </div>

            <!-- Item Details -->
            <div class="space-y-4 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" required placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" x-model="price" required placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border text-xl font-bold text-gray-900">
                </div>

                <div x-show="linkType === 'single'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <div class="flex items-center space-x-4">
                        <button type="button" @click="if(quantity > 1) quantity--" class="w-10 h-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                        </button>
                        <span class="text-xl font-medium" x-text="quantity"></span>
                        <button type="button" @click="quantity++" class="w-10 h-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Optional Image -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-center border-dashed border-2 border-gray-300 py-8 cursor-pointer hover:bg-gray-50">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-1 text-sm text-gray-600">
                        <span class="font-medium text-blue-600">Upload a file</span> (Optional)
                    </p>
                </div>
            </div>

            <button type="submit" class="w-full bg-black text-white font-semibold py-4 px-4 rounded-xl shadow hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors text-lg">
                Generate Link
            </button>
        </form>
    </div>

    <!-- Success Drawer/Modal -->
    <div x-show="showSuccessModal" x-cloak class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black bg-opacity-50 transition-opacity">
        <div @click.away="showSuccessModal = false" class="bg-white rounded-t-3xl sm:rounded-3xl p-6 w-full max-w-md shadow-2xl transform transition-all">
            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900">Link Generated!</h3>
                <p class="text-sm text-gray-500 mt-2">Your payment link is ready to be shared.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex justify-between items-center">
                <span class="text-gray-900 font-medium truncate mr-4" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-blue-600 font-semibold focus:outline-none flex-shrink-0">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" x-cloak class="text-green-600">Copied!</span>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-[#25D366] text-white font-semibold py-4 px-4 rounded-xl shadow hover:bg-[#128C7E] flex justify-center items-center space-x-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    <span>Share to WhatsApp</span>
                </button>
                <button @click="showSuccessModal = false; window.location.href='{{ route('shopsynch.dashboard') }}'" class="w-full bg-white border border-gray-300 text-gray-700 font-semibold py-4 px-4 rounded-xl shadow-sm hover:bg-gray-50">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
