<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <style>
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">
    <!-- Mobile-first container constraint -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-lg overflow-x-hidden">

        <!-- Header slot -->
        <header class="bg-white border-b border-gray-200 px-4 py-4 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-2">
                <!-- ShopSynch Logo/Brand -->
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                    S
                </div>
                <h1 class="text-xl font-bold text-gray-800">
                    @yield('header_title', 'ShopSynch')
                </h1>
            </div>
            @yield('header_actions')
        </header>

        <!-- Main Content -->
        <main class="pb-24">
            @yield('content')
        </main>

    </div>
</body>
</html>
