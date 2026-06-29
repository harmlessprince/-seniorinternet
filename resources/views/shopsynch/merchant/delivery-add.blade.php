@extends('shopsynch.layout')

@section('content')
<div x-data="addZoneFlow()" class="flex flex-col h-full bg-white min-h-screen relative">
    <!-- Header -->
    <div class="p-6 flex items-center border-b border-gray-100 z-10 sticky top-0 bg-white">
        <a href="{{ route('shopsynch.merchant.delivery-settings') }}" class="text-gray-600 mr-4">
            <i class="fa-solid fa-xmark text-xl"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Add New Zone</h1>
    </div>

    <div class="p-6 space-y-6 flex-1 pb-24">
        <!-- Zone Name -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Zone Name</label>
            <input type="text" x-model="zoneName" placeholder="e.g. Lagos Island" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none text-lg">
            <p class="text-xs text-gray-500 mt-1">A friendly name for you and your customers.</p>
        </div>

        <!-- Delivery Fee -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Delivery Fee</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-900 font-bold text-lg">₦</span>
                </div>
                <input type="number" x-model="fee" placeholder="0.00" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none text-lg font-bold">
            </div>
        </div>

        <!-- Locations -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Covered Locations (Optional)</label>
            <p class="text-xs text-gray-500 mb-3">Select states or LGAs that fall under this zone. If left empty, it acts as a "catch-all".</p>

            <!-- Pseudo Multi-select for MVP -->
            <div class="border border-gray-300 rounded-lg p-4 space-y-3 max-h-60 overflow-y-auto">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-black focus:ring-black">
                    <span class="text-gray-900">Lagos State (All)</span>
                </label>
                <div class="pl-8 space-y-3 border-l-2 border-gray-100 ml-2">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" checked class="w-5 h-5 rounded border-gray-300 text-black focus:ring-black accent-black">
                        <span class="text-gray-900">Eti-Osa (Lekki/VI)</span>
                    </label>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-black focus:ring-black accent-black">
                        <span class="text-gray-900">Ikeja</span>
                    </label>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-black focus:ring-black accent-black">
                        <span class="text-gray-900">Surulere</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Button -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-20">
        <button @click="saveZone" :disabled="!zoneName || !fee" :class="{'opacity-50 cursor-not-allowed': !zoneName || !fee}" class="w-full bg-black text-white font-bold py-4 rounded-lg text-lg hover:bg-gray-800 transition-colors flex items-center justify-center">
            <span x-show="!isSaving">Save Zone</span>
            <i x-show="isSaving" class="fa-solid fa-spinner fa-spin"></i>
        </button>
    </div>
</div>

<script>
function addZoneFlow() {
    return {
        zoneName: '',
        fee: '',
        isSaving: false,

        saveZone() {
            this.isSaving = true;
            setTimeout(() => {
                window.location.href = "{{ route('shopsynch.merchant.delivery-settings') }}";
            }, 800);
        }
    }
}
</script>
@endsection
