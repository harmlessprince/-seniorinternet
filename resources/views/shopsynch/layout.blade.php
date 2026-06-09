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
    <style>
        /* Custom scrollbar to make the mobile view cleaner */
        ::-webkit-scrollbar {
            width: 4px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-gray-200 min-h-screen text-gray-800 antialiased font-sans flex items-center justify-center">

    <!-- Mobile-First Layout Container -->
    <div class="max-w-md w-full mx-auto min-h-screen sm:min-h-[850px] relative bg-gray-50 shadow-2xl sm:rounded-3xl overflow-x-hidden overflow-y-auto flex flex-col">
        @yield('content')
    </div>

</body>
</html>
