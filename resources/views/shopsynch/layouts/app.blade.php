<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShopSynch</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10b981', // Emerald 500
                        'primary-dark': '#059669', // Emerald 600
                        secondary: '#f3f4f6', // Gray 100
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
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
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <!-- Mobile App Container -->
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 flex flex-col shadow-xl overflow-hidden">

        <!-- Header (Optional based on view) -->
        @hasSection('header')
            <header class="bg-white px-4 py-4 shadow-sm z-10 sticky top-0 flex items-center justify-between">
                @yield('header')
            </header>
        @endif

        <!-- Main Content Area -->
        <main class="flex-grow overflow-y-auto no-scrollbar @yield('main-classes', 'p-4') relative pb-24">
            @yield('content')
        </main>

        <!-- Footer / Bottom Nav (Optional) -->
        @hasSection('footer')
            <footer class="bg-white border-t border-gray-200 sticky bottom-0 z-20">
                @yield('footer')
            </footer>
        @endif

    </div>

</body>
</html>
