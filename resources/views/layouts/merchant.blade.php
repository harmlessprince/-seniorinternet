<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch Merchant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">
    <div class="max-w-md mx-auto min-h-screen bg-gray-50 shadow-xl overflow-hidden relative pb-16">
        @yield('content')

        <!-- Bottom Navigation (if not on onboarding) -->
        @if(!isset($hideNav) || !$hideNav)
        <nav class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around items-center h-16 text-gray-500 z-50">
            <a href="/dashboard" class="flex flex-col items-center justify-center w-full h-full hover:text-blue-600 {{ request()->is('dashboard') ? 'text-blue-600' : '' }}">
                <i class="fas fa-home text-xl mb-1"></i>
                <span class="text-[10px] font-semibold">Home</span>
            </a>
            <a href="/orders" class="flex flex-col items-center justify-center w-full h-full hover:text-blue-600 {{ request()->is('orders') ? 'text-blue-600' : '' }}">
                <i class="fas fa-box text-xl mb-1"></i>
                <span class="text-[10px] font-semibold">Orders</span>
            </a>
            <a href="/settings" class="flex flex-col items-center justify-center w-full h-full hover:text-blue-600 {{ request()->is('settings') ? 'text-blue-600' : '' }}">
                <i class="fas fa-cog text-xl mb-1"></i>
                <span class="text-[10px] font-semibold">Settings</span>
            </a>
        </nav>
        @endif
    </div>
</body>
</html>