<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Optional: Add custom fonts or small overrides if needed, but keeping it minimal for MVP */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-lg relative">
        @yield('content')
    </div>
</body>
</html>
