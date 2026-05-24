<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'ShopSynch')</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Custom scrollbar for webkit to keep mobile feel */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
        body {
            background-color: #e5e7eb; /* gray-200 background outside mobile view */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
        }
    </style>
</head>
<body class="antialiased text-gray-800">
    <!-- Mobile-first container -->
    <div class="max-w-md mx-auto min-h-screen bg-gray-50 relative overflow-hidden shadow-2xl flex flex-col">
        <!-- Main Content Area -->
        <main class="flex-grow overflow-y-auto pb-20">
            @yield('content')
        </main>

        <!-- Global Trust Footer (can be overridden or appended) -->
        <footer class="bg-white border-t border-gray-200 py-3 text-center absolute bottom-0 w-full z-10">
            <div class="flex items-center justify-center space-x-1 text-xs text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
                <span>Secured by <strong>ShopSynch</strong></span>
            </div>
        </footer>
    </div>
</body>
</html>
