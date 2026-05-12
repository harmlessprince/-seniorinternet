<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            background-color: #f3f4f6; /* bg-gray-100 */
        }
        /* Hide scrollbar for clean mobile look */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-xl relative overflow-hidden flex flex-col">
        
        <!-- Header Content Slot (Optional) -->
        @hasSection('header')
            <header class="bg-white px-4 py-3 border-b border-gray-200 sticky top-0 z-10">
                @yield('header')
            </header>
        @endif

        <!-- Main Content Slot -->
        <main class="flex-grow overflow-y-auto no-scrollbar pb-20">
            @yield('content')
        </main>

        <!-- Bottom Navigation (Optional) -->
        @hasSection('nav')
            <nav class="bg-white border-t border-gray-200 fixed bottom-0 w-full max-w-md flex justify-around py-3 pb-6 z-10">
                @yield('nav')
            </nav>
        @endif
    </div>
</body>
</html>
