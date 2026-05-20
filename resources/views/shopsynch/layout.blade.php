<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles if necessary, but Tailwind is preferred */
        body {
            background-color: #f3f4f6; /* bg-gray-100 */
        }
        /* Hide scrollbar for clean mobile look if needed */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="text-gray-800 antialiased font-sans">
    <div class="max-w-md mx-auto min-h-screen bg-gray-50 shadow-2xl relative overflow-x-hidden border-x border-gray-200">
        @yield('content')
    </div>
</body>
</html>