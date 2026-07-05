<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles for hidden scrollbar but functional scrolling */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-200 min-h-screen">
    <!-- Mobile Container Simulation -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 flex flex-col shadow-xl">
        <!-- Main Content -->
        <div class="flex-grow overflow-y-auto hide-scrollbar pb-24">
            @yield('content')
        </div>

        <!-- Navigation (Optional, implemented in specific views) -->
        @yield('navigation')
    </div>
</body>
</html>