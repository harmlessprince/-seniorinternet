<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch - Smart Order Links</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base styles to prevent scrolling on body when mobile container is active if needed, but for now standard tailwind */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-200">
    <!-- Mobile Container Simulation -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-lg border-x border-gray-200 overflow-hidden flex flex-col">
        @yield('content')
    </div>
</body>
</html>
