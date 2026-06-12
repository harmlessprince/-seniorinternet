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
        /* Mobile-first constraints */
        body {
            background-color: #f3f4f6; /* Gray 100 to contrast with the app container */
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
        }
    </style>
</head>
<body class="antialiased">
    <!-- App Container -->
    <div class="max-w-md mx-auto min-h-screen relative shadow-lg overflow-x-hidden border border-gray-200 bg-gray-50 flex flex-col">
        @yield('content')
    </div>
</body>
</html>
