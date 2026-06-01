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

    <!-- Custom Tailwind Config for Brand Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        shopsynch: {
                            light: '#f0fdf4',
                            DEFAULT: '#22c55e', // Green for WhatsApp vibe
                            dark: '#166534',
                        }
                    },
                    boxShadow: {
                        'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <!-- Mobile-First Container -->
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-lg relative overflow-x-hidden flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b border-gray-100 p-4 sticky top-0 z-10">
            <div class="flex justify-between items-center">
                <a href="/shopsynch/dashboard" class="text-xl font-bold text-shopsynch-dark">ShopSynch</a>
                @yield('header_actions')
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow p-4 bg-gray-50/50">
            @yield('content')
        </main>

        <!-- Optional Bottom Navigation for Merchant -->
        @if(View::hasSection('bottom_nav'))
            <nav class="bg-white border-t border-gray-200 sticky bottom-0 z-10 px-4 py-2 flex justify-around">
                @yield('bottom_nav')
            </nav>
        @endif
    </div>
</body>
</html>