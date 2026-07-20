<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom tweaks for mobile styling */
        body {
            background-color: #f3f4f6; /* bg-gray-100 */
        }
    </style>
</head>
<body class="antialiased">
    <div class="max-w-md mx-auto min-h-screen relative flex flex-col bg-gray-50 text-gray-900 shadow-xl overflow-hidden">
        @yield('content')
    </div>
</body>
</html>
