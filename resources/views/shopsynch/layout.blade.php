<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-xl relative overflow-x-hidden flex flex-col" id="app">
        <main class="flex-grow pb-20 relative">
            @yield('content')
        </main>

        @if(!isset($hideNav) || !$hideNav)
        <!-- Bottom Navigation -->
        <nav class="absolute bottom-0 w-full bg-white border-t border-gray-200 z-40 px-6 py-3 flex justify-between items-center text-xs font-medium text-gray-500 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('shopsynch.dashboard') ? 'text-blue-600' : 'hover:text-gray-800' }}">
                <i class="fas fa-home text-xl"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('shopsynch.orders*') ? 'text-blue-600' : 'hover:text-gray-800' }}">
                <i class="fas fa-receipt text-xl"></i>
                <span>Orders</span>
            </a>
            <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('shopsynch.settings') ? 'text-blue-600' : 'hover:text-gray-800' }}">
                <i class="fas fa-cog text-xl"></i>
                <span>Settings</span>
            </a>
        </nav>
        @endif
    </div>
</body>
</html>
