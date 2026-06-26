<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Hide scrollbar for a cleaner mobile app look on desktop */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-xl overflow-hidden flex flex-col">
        <!-- Header -->
        @hasSection('header')
            <header class="bg-white px-4 py-4 shadow-sm z-10 flex items-center justify-between sticky top-0">
                @yield('header')
            </header>
        @endif

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto pb-20 relative">
            @yield('content')
        </main>

        <!-- Bottom Nav (Optional) -->
        @hasSection('bottom-nav')
            <nav class="bg-white border-t border-gray-200 fixed bottom-0 w-full max-w-md z-20 pb-safe">
                @yield('bottom-nav')
            </nav>
        @endif
    </div>
</body>
</html>