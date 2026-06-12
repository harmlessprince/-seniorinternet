@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<div class="bg-white p-5 shadow-sm border-b border-gray-100 flex items-center space-x-3 z-10 sticky top-0">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-xl font-bold text-gray-900">Create Quick Link</h1>
</div>

<div x-data="createLinkForm()" class="p-5 flex-1 relative h-full">
    <form @submit.prevent="generateLink" class="space-y-5 pb-24">

        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button type="button" @click="linkType = 'single'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'">
                Single-Use Invoice
            </button>
            <button type="button" @click="linkType = 'reusable'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'">
                Reusable Link
            </button>
        </div>

        <!-- Product Image (Optional) -->
        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 cursor-pointer">
            <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span class="text-sm font-medium">Add Product Image (Optional)</span>
        </div>

        <!-- Item Details -->
        <div>
            <label for="itemName" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" id="itemName" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-lg">
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 text-lg font-bold">₦</span>
                </div>
                <input type="number" id="price" x-model="price" placeholder="0.00" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 pl-10 border focus:ring-blue-500 focus:border-blue-500 text-lg font-bold">
            </div>
        </div>

        <div x-show="linkType === 'reusable'" x-transition>
            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity (Optional)</label>
            <input type="number" id="quantity" x-model="quantity" placeholder="Leave empty for unlimited" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Action Button Fixed at Bottom -->
        <div class="absolute bottom-6 left-5 right-5">
            <button type="submit" :disabled="!itemName || !price" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 disabled:opacity-50 transition-transform active:scale-95 text-lg">
                Generate Link
            </button>
        </div>
    </form>

    <!-- Success Drawer/Modal -->
    <div x-show="showSuccess" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-gray-900 bg-opacity-50" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <!-- Drawer content -->
        <div @click.away="showSuccess = false" class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl p-6 transform transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Link Generated!</h2>
                <p class="text-gray-500 mt-1">Your payment link is ready to be shared.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <span class="text-blue-600 font-medium truncate mr-3" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-900 focus:outline-none p-2 bg-white rounded-md border shadow-sm flex-shrink-0">
                    <svg x-show="!copied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <svg x-show="copied" class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </button>
            </div>

            <!-- Share Actions -->
            <div class="space-y-3">
                <button @click="shareToWhatsApp" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-md hover:bg-green-600 flex items-center justify-center space-x-2 text-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <span>Share to WhatsApp</span>
                </button>

                <button @click="showSuccess = false; itemName = ''; price = '';" class="w-full bg-white text-gray-700 font-bold py-4 rounded-xl border border-gray-300 shadow-sm hover:bg-gray-50 text-lg">
                    Create Another
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function createLinkForm() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: '',
            showSuccess: false,
            generatedLink: '',
            copied: false,

            generateLink() {
                // Mock link generation
                const id = Math.random().toString(36).substring(2, 8);
                // Use the base URL for the simulated checkout show route
                const baseUrl = window.location.origin;
                this.generatedLink = `${baseUrl}/shopsynch/p/${id}`;
                this.showSuccess = true;
                this.copied = false;
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 2000);
                });
            },

            shareToWhatsApp() {
                const text = encodeURIComponent(`Hi! Here is the payment link for ${this.itemName}: ${this.generatedLink}`);
                window.open(`https://wa.me/?text=${text}`, '_blank');
            }
        }
    }
</script>
@endsection
