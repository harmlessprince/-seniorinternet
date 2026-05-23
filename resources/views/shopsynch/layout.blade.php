<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title')</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile-first base styles */
        body {
            background-color: #f3f4f6; /* bg-gray-100 */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Large typography overrides */
        input, select, textarea {
            font-size: 16px !important; /* Prevents iOS zooming */
        }

        .trust-marker {
            display: inline-flex;
            align-items: center;
            font-size: 0.75rem;
            color: #4b5563; /* text-gray-600 */
        }

        .trust-marker svg {
            width: 1rem;
            height: 1rem;
            margin-right: 0.25rem;
            color: #10b981; /* text-green-500 */
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- App Container: Simulates mobile view on desktop -->
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-xl border-x border-gray-200 relative overflow-hidden flex flex-col">

        @hasSection('header')
            <header class="bg-white border-b border-gray-100 px-4 py-3 sticky top-0 z-10 shadow-sm flex items-center justify-between">
                @yield('header')
            </header>
        @endif

        <main class="flex-grow p-4 pb-24 overflow-y-auto">
            @yield('content')
        </main>

        @hasSection('bottom-nav')
            <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-4 py-3 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-10 flex justify-around">
                @yield('bottom-nav')
            </div>
        @endif

        @hasSection('floating-action')
            <div class="absolute bottom-6 right-6 z-20">
                @yield('floating-action')
            </div>
        @endif
    </div>

    <!-- Ionicons for general icons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    @stack('scripts')
</body>
</html>
