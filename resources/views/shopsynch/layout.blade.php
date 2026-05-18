<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile-first constraints and enhancements */
        body {
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
</head>
<body class="antialiased text-gray-800">
    <div class="max-w-md mx-auto min-h-screen bg-gray-50 shadow-lg relative overflow-hidden flex flex-col">
        @yield('content')
    </div>
</body>
</html>