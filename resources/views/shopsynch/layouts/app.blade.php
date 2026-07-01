<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Base styles to enforce a clean mobile look and feel */
        body {
            background-color: #f3f4f6; /* Tailwind gray-100 */
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased text-gray-800">
    <!-- Mobile Container Wrapper -->
    <div class="max-w-md mx-auto min-h-screen relative bg-white shadow-lg overflow-x-hidden flex flex-col">
        <!-- Header -->
        <header class="flex items-center justify-between p-4 border-b border-gray-200">
            <div class="font-bold text-xl text-blue-600">ShopSynch</div>
            @hasSection('header_actions')
                @yield('header_actions')
            @endif
        </header>

        <!-- Main Content -->
        <main class="flex-grow p-4 bg-gray-50 relative pb-20">
            @yield('content')
        </main>

        <!-- Footer / Navigation -->
        @hasSection('footer')
            @yield('footer')
        @else
            <!-- Default empty footer to reserve space if needed, or simple copyright -->
        @endif
    </div>
</body>
</html>
