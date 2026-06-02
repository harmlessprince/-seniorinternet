<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'ShopSynch')</title>

    <!-- Tailwind CSS (CDN for MVP) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (CDN for MVP) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Colors and Fonts config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10B981', // Emerald-500
                        primaryDark: '#059669', // Emerald-600
                        secondary: '#3B82F6', // Blue-500
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* Mobile-first specific fixes */
        body {
            background-color: #f3f4f6; /* gray-100 to show the phone bounds on desktop */
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="antialiased text-gray-900 bg-gray-100 min-h-screen">

    <!-- Mobile App Container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-xl overflow-x-hidden border-x border-gray-200 flex flex-col">

        <!-- Header / Navigation (Optional per page) -->
        @yield('header')

        <!-- Main Content Area -->
        <main class="flex-grow pb-24">
            @yield('content')
        </main>

        <!-- Footer / Bottom Nav (Optional) -->
        @yield('footer')

    </div>

</body>
</html>
