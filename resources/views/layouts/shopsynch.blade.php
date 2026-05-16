<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile-first specific custom styles if any */
        body {
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
</head>
<body>
    <!-- Mobile-first container -->
    <div class="max-w-md mx-auto min-h-screen bg-white shadow-xl relative flex flex-col font-sans">
        @yield('content')
    </div>
</body>
</html>
