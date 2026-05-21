<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile-first constraints */
        body {
            background-color: #f3f4f6; /* Tailwind gray-100 */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        .shopsynch-container {
            max-width: 430px; /* Max width for mobile-first simulation */
            margin: 0 auto;
            min-height: 100vh;
            background-color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); /* shadow-xl */
            overflow: hidden;
            position: relative;
        }
    </style>
</head>
<body class="antialiased text-gray-900">
    <div class="shopsynch-container">
        @yield('content')
    </div>
</body>
</html>
