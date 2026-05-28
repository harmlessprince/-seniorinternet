<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Base styles */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Mobile-first constraints */
        .mobile-container {
            max-width: 430px; /* Max width of large phones like iPhone Max */
            margin: 0 auto;
            min-height: 100vh;
            background-color: #f9fafb; /* gray-50 */
            position: relative;
            box-shadow: 0 0 15px rgba(0,0,0,0.05); /* subtle shadow for desktop context */
        }

        /* Hide scrollbar for clean mobile look but allow scrolling */
        .mobile-container::-webkit-scrollbar {
            display: none;
        }
        .mobile-container {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-200">
    <!-- Desktop background is gray, main app is centered and looks like a phone -->
    <div class="mobile-container overflow-y-auto">
        @yield('content')
    </div>
</body>
</html>
