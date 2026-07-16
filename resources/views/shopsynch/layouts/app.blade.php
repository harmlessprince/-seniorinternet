<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch</title>

    <!-- Tailwind CSS (CDN for MVP) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome (CDN for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js (CDN for interactivity) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Custom styles for consistent mobile-first appearance */
        body {
            background-color: #f3f4f6; /* Tailwind gray-100 */
        }
        .shopsynch-container {
            /* Mobile-first constraints */
            max-width: 430px; /* Max width of large phones like iPhone Pro Max */
            margin: 0 auto;
            min-height: 100vh;
            background-color: #ffffff;
            position: relative;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
        }

        /* Hide scrollbar for cleaner look on desktop simulation */
        .shopsynch-container::-webkit-scrollbar {
            display: none;
        }
        .shopsynch-container {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="antialiased text-gray-800">
    <div class="shopsynch-container">
        <!-- Header -->
        @hasSection('header')
            <header class="sticky top-0 z-10 bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between">
                @yield('header')
            </header>
        @endif

        <!-- Main Content -->
        <main class="flex-grow overflow-y-auto w-full relative">
            @yield('content')
        </main>

        <!-- Bottom Nav / Footer (Optional) -->
        @hasSection('footer')
            <footer class="sticky bottom-0 z-10 bg-white border-t border-gray-200 w-full pb-safe">
                @yield('footer')
            </footer>
        @endif
    </div>
</body>
</html>
