<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Custom tweaks can go here */
    </style>
</head>
<body class="bg-gray-200">
    <!-- Mobile-first wrapper -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 flex flex-col shadow-2xl">

        <!-- Header -->
        @hasSection('header')
            <header class="bg-white shadow-sm px-4 py-3 sticky top-0 z-10 flex justify-between items-center border-b border-gray-100">
                @yield('header')
            </header>
        @endif

        <!-- Main Content -->
        <main class="flex-grow overflow-y-auto w-full @hasSection('footer') pb-24 @endif">
            @yield('content')
        </main>

        <!-- Footer / Sticky Bottom Navigation -->
        @hasSection('footer')
            <footer class="sticky bottom-0 bg-white border-t border-gray-200 z-10">
                @yield('footer')
            </footer>
        @endif

        <!-- Global Modals/Drawers -->
        @yield('modals')
    </div>
</body>
</html>
