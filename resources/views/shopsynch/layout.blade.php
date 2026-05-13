<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Hide scrollbar for a cleaner mobile app feel while still allowing scrolling */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-gray-100 flex justify-center items-start min-h-screen">
    <!-- Mobile-first container constraint -->
    <div class="w-full max-w-md bg-white min-h-screen shadow-2xl relative flex flex-col">
        <!-- Top Navigation (optional, can be overridden) -->
        @hasSection('header')
            <header class="bg-white border-b px-4 py-3 sticky top-0 z-10 flex items-center justify-between">
                @yield('header')
            </header>
        @endif

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto no-scrollbar pb-20">
            @yield('content')
        </main>

        <!-- Bottom Navigation / Floating elements (optional) -->
        @yield('bottom_nav')
    </div>

    <!-- Scripts section for simple interactivity -->
    @yield('scripts')
</body>
</html>