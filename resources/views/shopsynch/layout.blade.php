<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            background-color: #f3f4f6; /* gray-100 for desktop background */
        }
    </style>
</head>
<body class="text-gray-800 antialiased font-sans">
    <div class="max-w-md mx-auto min-h-screen relative bg-white shadow-2xl overflow-x-hidden">
        @yield('content')
    </div>
</body>
</html>