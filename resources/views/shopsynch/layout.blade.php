<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
</head>
<body class="antialiased text-gray-800">
    <!-- Mobile-first constraint container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-white shadow-lg overflow-hidden flex flex-col">
        <!-- Content Area -->
        <main class="flex-1 w-full h-full relative">
            @yield('content')
        </main>
    </div>
</body>
</html>
