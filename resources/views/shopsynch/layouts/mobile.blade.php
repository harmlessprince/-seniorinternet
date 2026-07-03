<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base styles if needed */
        body {
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
</head>
<body>
    <div class="max-w-md mx-auto min-h-screen relative bg-white shadow-xl overflow-hidden flex flex-col">
        <!-- Header -->
        <header class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md z-10">
            <h1 class="text-xl font-bold">@yield('header_title', 'ShopSynch')</h1>
            @yield('header_actions')
        </header>

        <!-- Main Content -->
        <main class="flex-grow overflow-y-auto p-4 relative bg-gray-50">
            @yield('content')
        </main>

        <!-- Optional Footer / Bottom Nav -->
        @yield('footer')
    </div>
</body>
</html>
