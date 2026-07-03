@extends('shopsynch.layouts.mobile')

@section('header_title', 'Add New Zone')

@section('header_actions')
<a href="{{ route('shopsynch.settings') }}" class="text-white hover:text-gray-200">
    <i class="fas fa-times text-xl"></i>
</a>
@endsection

@section('content')
<div class="pb-6" x-data="addZoneForm()">

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
            <input type="text" x-model="zoneName" placeholder="e.g. Lagos Island" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-lg">₦</span>
                </div>
                <input type="number" x-model="fee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
            </div>
        </div>

        <div class="mb-4 border-t pt-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Select Locations (Optional)</label>
            <p class="text-xs text-gray-500 mb-2">Select the states or areas that belong to this zone.</p>

            <div class="border border-gray-200 rounded-lg max-h-48 overflow-y-auto">
                <label class="flex items-center p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="ml-3 text-sm text-gray-700">Abuja</span>
                </label>
                <label class="flex items-center p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="ml-3 text-sm text-gray-700">Lagos</span>
                </label>
                <label class="flex items-center p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="ml-3 text-sm text-gray-700">Ogun</span>
                </label>
                <label class="flex items-center p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="ml-3 text-sm text-gray-700">Oyo</span>
                </label>
                <label class="flex items-center p-3 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="ml-3 text-sm text-gray-700">Rivers</span>
                </label>
            </div>
        </div>

    </div>

    <button @click="saveZone" :disabled="!zoneName || !fee" :class="(!zoneName || !fee) ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 shadow-lg'" class="w-full text-white font-bold py-4 rounded-xl transition-all">
        <span x-show="!isSaving">Save Zone</span>
        <span x-show="isSaving"><i class="fas fa-spinner fa-spin mr-2"></i> Saving...</span>
    </button>
</div>

<script>
    function addZoneForm() {
        return {
            zoneName: '',
            fee: '',
            isSaving: false,

            saveZone() {
                if (!this.zoneName || !this.fee) return;
                this.isSaving = true;

                // Mock API call
                setTimeout(() => {
                    this.isSaving = false;
                    window.location.href = "{{ route('shopsynch.settings') }}";
                }, 800);
            }
        }
    }
</script>
@endsection
