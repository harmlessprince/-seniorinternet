@extends('shopsynch.layouts.app')

@section('title', 'Order Details')

@section('header_actions')
<a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-500 hover:text-gray-800 flex items-center">
    <i class="fas fa-chevron-left mr-2"></i> Back
</a>
@endsection

@section('content')
<div x-data="orderDetails()" class="space-y-6">

    <!-- Order Header -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Order #ORD-8932</h1>
            <p class="text-sm text-gray-500">Paid Oct 26, 10:45 AM</p>
        </div>
        <div class="px-3 py-1 rounded-full text-xs font-bold" :class="statusClass()" x-text="statusText()"></div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-lg border-b pb-2 text-gray-800">Customer Details</h2>

        <div class="grid grid-cols-1 gap-3">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Full Name</p>
                <p class="font-medium text-gray-800">Emeka Okafor</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Phone Number</p>
                <p class="font-medium text-blue-600 flex items-center justify-between">
                    08012345678
                    <a href="tel:08012345678" class="text-gray-400 hover:text-blue-600"><i class="fas fa-phone"></i> Call</a>
                </p>
            </div>
             <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Email</p>
                <p class="font-medium text-gray-800">emeka.okafor@example.com</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Delivery Address</p>
                <p class="font-medium text-gray-800 bg-gray-50 p-3 rounded-lg border border-gray-100 mt-1">
                    14 Awolowo Road, Ikoyi<br>
                    Lagos, Lagos State
                </p>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="font-semibold text-lg border-b pb-2 text-gray-800">Order Summary</h2>

        <div class="flex justify-between items-center py-2">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gray-200 rounded-md flex items-center justify-center text-gray-400">
                    <i class="fas fa-shoe-prints"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">Qty: 1</p>
                </div>
            </div>
            <p class="font-bold text-gray-800">₦25,000</p>
        </div>

        <div class="border-t border-gray-100 pt-3 space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span>
                <span>₦25,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Delivery (Ikoyi)</span>
                <span>₦3,000</span>
            </div>
            <div class="flex justify-between font-bold text-lg text-gray-800 pt-2 border-t border-dashed border-gray-200">
                <span>Total Paid</span>
                <span class="text-green-600">₦28,000</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div x-show="status === 'pending'" class="space-y-3 pb-6">
        <button @click="markAsShipped()" :disabled="updating" :class="{'opacity-50 cursor-not-allowed': updating}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md transition duration-200 hover:bg-blue-700 flex justify-center items-center">
             <span x-show="!updating">Mark as Shipped</span>
             <span x-show="updating" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i> Updating...</span>
        </button>
        <button class="w-full bg-white border border-gray-300 text-gray-700 font-medium py-3 rounded-xl shadow-sm transition duration-200 hover:bg-gray-50 flex justify-center items-center">
            <i class="fas fa-motorcycle mr-2 text-gray-500"></i> Request Dispatch Rider (Mock)
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderDetails', () => ({
            status: 'pending',
            updating: false,

            statusClass() {
                if(this.status === 'pending') return 'bg-orange-100 text-orange-700';
                if(this.status === 'shipped') return 'bg-blue-100 text-blue-700';
                return 'bg-gray-100 text-gray-700';
            },

            statusText() {
                if(this.status === 'pending') return 'Pending';
                if(this.status === 'shipped') return 'Shipped';
                return 'Completed';
            },

            markAsShipped() {
                this.updating = true;
                setTimeout(() => {
                    this.status = 'shipped';
                    this.updating = false;
                }, 1000);
            }
        }))
    })
</script>
@endsection