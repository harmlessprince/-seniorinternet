<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #e5e7eb; /* Darker background to highlight the mobile container on desktop */
        }
    </style>
</head>
<body class="text-gray-800 antialiased">
    <!-- Mobile-first container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-2xl overflow-hidden flex flex-col">

        <!-- Header (Optional, can be overridden or hidden) -->
        @hasSection('header')
            <header class="bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-10 flex items-center shadow-sm">
                @yield('header')
            </header>
        @endif

        <!-- Main Content -->
        <main class="flex-grow p-4 overflow-y-auto">
            @yield('content')
        </main>

        <!-- Footer / Bottom Navigation (Optional) -->
        @hasSection('footer')
            <footer class="bg-white border-t border-gray-200 px-4 py-3 sticky bottom-0 z-10">
                @yield('footer')
            </footer>
        @endif
    </div>

    @yield('scripts')
</body>
</html>
