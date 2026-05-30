<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-200">
    <!-- Mobile-first container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-xl overflow-x-hidden flex flex-col font-sans">
        @yield('content')
    </div>
</body>
</html>
