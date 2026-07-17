<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Custom utilities */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-900 antialiased">
    <!-- Mobile Emulator Container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-slate-50 flex flex-col shadow-xl overflow-hidden">

        @hasSection('header')
            <header class="bg-white px-4 py-4 border-b border-gray-200 sticky top-0 z-10 flex items-center justify-between">
                @yield('header')
            </header>
        @endif

        <!-- Main Content Area -->
        <main class="flex-grow overflow-y-auto hide-scrollbar @yield('main-classes', 'p-4 pb-24')">
            @yield('content')
        </main>

        @hasSection('footer')
            <footer class="bg-white border-t border-gray-200 sticky bottom-0 z-10 w-full">
                @yield('footer')
            </footer>
        @endif
    </div>

    @stack('scripts')
</body>
</html>
