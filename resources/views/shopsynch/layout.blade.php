<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js (CDN) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Mobile-first constraints */
        body {
            background-color: #f3f4f6; /* bg-gray-100 */
        }
    </style>
</head>
<body class="antialiased text-gray-900">
    <div class="max-w-md mx-auto min-h-screen relative flex flex-col bg-white shadow-lg overflow-x-hidden">

        <!-- Header -->
        @hasSection('header')
            <header class="bg-white sticky top-0 z-10 border-b border-gray-200 shadow-sm p-4 flex items-center justify-between">
                @yield('header')
            </header>
        @endif

        <!-- Main Content -->
        <main class="flex-grow overflow-y-auto relative bg-white pb-24">
            @yield('content')
        </main>

        <!-- Footer / Navigation -->
        @hasSection('footer')
            <footer class="bg-white border-t border-gray-200 sticky bottom-0 z-20 w-full p-4 flex justify-around">
                @yield('footer')
            </footer>
        @endif

    </div>
</body>
</html>
