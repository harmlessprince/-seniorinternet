@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div x-data="dashboardData()" class="flex flex-col h-full bg-gray-50 flex-grow relative">

    <!-- Header -->
    <header class="pt-10 pb-20 px-6 bg-primary text-white rounded-b-3xl shadow-md relative z-10">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-sm opacity-90">Welcome back,</p>
                <h1 class="text-2xl font-bold">Oluwafemi's Store</h1>
            </div>
            <a href="{{ route('shopsynch.settings') }}" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm">
                <i class="fas fa-cog"></i>
            </a>
        </div>

        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 shadow-inner">
            <p class="text-sm opacity-90 mb-1">Total Received (Today)</p>
            <h2 class="text-3xl font-bold">₦45,500</h2>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="px-6 py-6 -mt-10 relative z-20 flex-grow overflow-y-auto pb-32">

        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-primary font-medium">View All</a>
        </div>

        <!-- Orders List -->
        <div class="space-y-4">
            <!-- Order Card 1 -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-primary flex items-center justify-center mr-4">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Chinedu Okafor • 2m ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center mr-4">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Vintage Graphic Tee</p>
                        <p class="text-xs text-gray-500">Aisha Bello • 1h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦12,500</p>
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-full mt-1">Shipped</span>
                </div>
            </div>

            <!-- Order Card 3 -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center mr-4">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Handbag Set</p>
                        <p class="text-xs text-gray-500">Grace Effiong • 3h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦8,000</p>
                    <span class="inline-block px-2 py-1 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full mt-1">Completed</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-30">
        <button @click="openModal()" class="w-full bg-gray-900 text-white rounded-2xl py-4 px-6 shadow-xl shadow-black/20 flex items-center justify-center space-x-3 transform transition active:scale-95 hover:bg-black">
            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                <i class="fas fa-link text-white"></i>
            </div>
            <span class="font-bold text-lg">Create Payment Link</span>
        </button>
    </div>

    <!-- Quick Link Form Drawer / Modal -->
    <div x-show="isModalOpen"
         class="absolute inset-0 z-40 bg-black/50 backdrop-blur-sm transition-opacity"
         x-transition.opacity
         style="display: none;">

        <!-- Drawer content -->
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl transform transition-transform"
             x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.away="closeModal()">

            <!-- Drag handle -->
            <div class="w-full flex justify-center pt-4 pb-2" @click="closeModal()">
                <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
            </div>

            <div class="px-6 pb-8 pt-2 max-h-[85vh] overflow-y-auto">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800" x-text="step === 'form' ? 'New Payment Link' : 'Link Created!'"></h2>
                    <button @click="closeModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Form Step -->
                <div x-show="step === 'form'">
                    <form @submit.prevent="generateLink">
                        <div class="space-y-5">

                            <!-- Link Type Toggle -->
                            <div class="bg-gray-100 p-1 rounded-xl flex">
                                <button type="button" @click="linkType = 'single'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="linkType === 'single' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'">
                                    Single-Use (Invoice)
                                </button>
                                <button type="button" @click="linkType = 'reusable'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="linkType === 'reusable' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'">
                                    Reusable (Bio Link)
                                </button>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border">
                            </div>

                            <div class="flex space-x-4">
                                <div class="flex-grow">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-gray-500 font-bold">₦</span>
                                        </div>
                                        <input type="number" x-model="price" placeholder="0.00" required min="100" class="block w-full pl-8 rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border">
                                    </div>
                                </div>

                                <div class="w-1/3" x-show="linkType === 'reusable'">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                                    <input type="number" x-model="quantity" placeholder="∞" min="1" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border text-center">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Product Image (Optional)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-100 cursor-pointer transition-colors">
                                    <i class="fas fa-image text-2xl mb-2 text-gray-400"></i>
                                    <span class="text-sm">Tap to upload photo</span>
                                </div>
                            </div>

                        </div>

                        <div class="mt-8">
                            <button type="submit" :disabled="!isFormValid() || generating" :class="{ 'opacity-50 cursor-not-allowed': !isFormValid() || generating }" class="w-full bg-primary hover:bg-primary_dark text-white font-bold py-4 px-4 rounded-xl shadow-lg shadow-primary/30 transition-all transform active:scale-95 flex items-center justify-center">
                                <span x-show="!generating">Generate Link</span>
                                <span x-show="generating" class="flex items-center">
                                    <i class="fas fa-circle-notch fa-spin mr-2"></i> Creating...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Success Step -->
                <div x-show="step === 'success'" style="display: none;" class="text-center py-4">
                    <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-3xl text-primary"></i>
                    </div>

                    <h3 class="font-bold text-gray-900 text-lg mb-1" x-text="itemName"></h3>
                    <p class="text-gray-500 mb-6 font-medium">₦<span x-text="price"></span></p>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-center justify-between">
                        <span class="text-gray-800 font-mono text-sm truncate mr-3" x-text="generatedUrl"></span>
                        <button @click="copyLink" class="text-primary font-bold text-sm whitespace-nowrap bg-emerald-50 px-3 py-1.5 rounded-lg flex items-center">
                            <i class="fas" :class="copied ? 'fa-check' : 'fa-copy'" class="mr-1.5"></i>
                            <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                        </button>
                    </div>

                    <div class="space-y-3">
                        <a :href="'https://wa.me/?text=Hi! Pay for ' + encodeURIComponent(itemName) + ' here: ' + encodeURIComponent(generatedUrl)" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition-all flex items-center justify-center">
                            <i class="fab fa-whatsapp text-xl mr-2"></i>
                            Share to WhatsApp
                        </a>

                        <button @click="closeModal()" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-3.5 px-4 rounded-xl hover:bg-gray-50 transition-all">
                            Done
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
    function dashboardData() {
        return {
            isModalOpen: false,
            step: 'form', // 'form' or 'success'
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: '',
            generating: false,
            generatedUrl: '',
            copied: false,

            openModal() {
                this.isModalOpen = true;
                this.step = 'form';
                this.resetForm();
            },

            closeModal() {
                this.isModalOpen = false;
            },

            resetForm() {
                this.linkType = 'single';
                this.itemName = '';
                this.price = '';
                this.quantity = '';
                this.generating = false;
                this.copied = false;
            },

            isFormValid() {
                return this.itemName.trim() !== '' && this.price !== '' && parseFloat(this.price) > 0;
            },

            generateLink() {
                if (this.isFormValid()) {
                    this.generating = true;

                    // Generate a random mock ID for the URL
                    const randomId = Math.random().toString(36).substring(2, 8);

                    // Mock API call
                    setTimeout(() => {
                        this.generating = false;
                        // Build full URL to the local checkout route
                        const baseUrl = window.location.origin;
                        this.generatedUrl = baseUrl + '/shopsynch/p/' + randomId;
                        this.step = 'success';
                    }, 800);
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 2000);
                });
            }
        }
    }
</script>
@endsection
