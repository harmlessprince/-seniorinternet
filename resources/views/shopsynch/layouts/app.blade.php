<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Custom scrollbar to hide for mobile-like feel, but allow scrolling */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
    </style>
</head>
<body class="bg-gray-200 antialiased font-sans text-gray-900">
    <!-- Mobile Container Wrapper -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-xl overflow-x-hidden flex flex-col">

        <!-- Header / Navigation (optional based on view, can be yielded) -->
        @yield('header')

        <!-- Main Content -->
        <main class="flex-grow flex flex-col w-full">
            @yield('content')
        </main>

        <!-- Footer / Bottom Nav (optional) -->
        @yield('footer')

    </div>
</body>
</html>
