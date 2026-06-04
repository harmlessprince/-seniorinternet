<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <style>
        /* Base styles to ensure consistency and clean typography */
        body {
            background-color: #f3f4f6; /* bg-gray-100 */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #111827; /* text-gray-900 */
        }
        /* Mobile-first constraints are handled by the container below */
    </style>
</head>
<body class="antialiased">
    <!-- Mobile-first layout container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-white shadow-lg overflow-x-hidden">
        @yield('content')
    </div>
</body>
</html>
