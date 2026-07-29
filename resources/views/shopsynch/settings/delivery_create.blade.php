@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Add Delivery Zone')

@section('header')
<header class="p-4 border-b border-gray-100 flex items-center bg-white sticky top-0 z-10">
    <a href="{{ route('shopsynch.settings.delivery') }}" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 rounded-full transition-colors">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 class="text-lg font-bold text-gray-900 ml-2">Add Delivery Zone</h1>
</header>
@endsection

@section('content')
<div class="px-6 py-4 flex-1 flex flex-col" x-data="addZoneForm()">
    <form @submit.prevent="saveZone" class="flex flex-col flex-1">

        <!-- Zone Name -->
        <div class="mb-5">
            <label for="zone_name" class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
            <input type="text" id="zone_name" x-model="zoneName" placeholder="e.g. Island, Outside Lagos" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all">
        </div>

        <!-- Delivery Fee -->
        <div class="mb-6 relative">
            <label for="fee" class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pt-6 pointer-events-none text-gray-500 font-medium">
                ₦
            </div>
            <input type="text" id="fee" x-model="fee" @input="formatFee" placeholder="0.00" inputmode="numeric" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-lg font-semibold rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 pl-8 transition-all">
        </div>

        <!-- Locations (Advanced) -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-2">
                <label class="block text-sm font-medium text-gray-700">Covered Locations</label>
                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Optional</span>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-800 mb-3">
                <i class="fa-solid fa-circle-info mr-1.5"></i> Add specific States or LGAs if you want to be precise, otherwise this zone acts as a custom option.
            </div>

            <div class="relative">
                <input type="text" placeholder="Search LGA or State..." class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 pl-10">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>

            <!-- Mock selected tags -->
            <div class="flex flex-wrap gap-2 mt-3" x-show="selectedLocations.length > 0">
                <template x-for="(loc, index) in selectedLocations" :key="index">
                    <span class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-gray-900 text-white">
                        <span x-text="loc"></span>
                        <button type="button" @click="removeLoc(index)" class="ml-1.5 text-gray-300 hover:text-white">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </span>
                </template>
            </div>

            <!-- Mock suggestions -->
            <div class="mt-3 border border-gray-200 rounded-xl overflow-hidden divide-y divide-gray-100" x-show="selectedLocations.length === 0">
                <button type="button" @click="addLoc('Lekki Phase 1')" class="w-full text-left px-4 py-3 text-sm hover:bg-gray-50 text-gray-700 flex justify-between items-center">
                    Lekki Phase 1 <i class="fa-solid fa-plus text-gray-400"></i>
                </button>
                <button type="button" @click="addLoc('Victoria Island')" class="w-full text-left px-4 py-3 text-sm hover:bg-gray-50 text-gray-700 flex justify-between items-center">
                    Victoria Island <i class="fa-solid fa-plus text-gray-400"></i>
                </button>
                <button type="button" @click="addLoc('Ikoyi')" class="w-full text-left px-4 py-3 text-sm hover:bg-gray-50 text-gray-700 flex justify-between items-center">
                    Ikoyi <i class="fa-solid fa-plus text-gray-400"></i>
                </button>
            </div>
        </div>

        <!-- Spacer -->
        <div class="flex-grow"></div>

        <!-- Submit Button -->
        <div class="mt-auto pb-6 pt-4">
            <button type="submit"
                :disabled="!isValid"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-xl text-lg px-5 py-4 text-center disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-md flex items-center justify-center">
                <template x-if="isSaving">
                    <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                </template>
                <span x-text="isSaving ? 'Saving...' : 'Save Zone'"></span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('addZoneForm', () => ({
            zoneName: '',
            fee: '',
            isSaving: false,
            selectedLocations: [],

            get isValid() {
                return this.zoneName.trim() !== '' && this.fee !== '';
            },

            formatFee(e) {
                let val = this.fee.replace(/\D/g, '');
                this.fee = val.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            },

            addLoc(name) {
                if(!this.selectedLocations.includes(name)){
                    this.selectedLocations.push(name);
                }
            },

            removeLoc(index) {
                this.selectedLocations.splice(index, 1);
            },

            saveZone() {
                if (!this.isValid) return;

                this.isSaving = true;
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.settings.delivery') }}";
                }, 800);
            }
        }))
    })
</script>
@endsection
