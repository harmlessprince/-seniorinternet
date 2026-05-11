<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'ShopSynch')</title>
    <!-- Tailwind CSS via CDN for rapid prototyping MVP -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile-first constraint for desktop viewing */
        body {
            background-color: #f3f4f6; /* bg-gray-100 */
        }
        .mobile-container {
            max-width: 430px; /* iPhone 14 Pro Max width approx */
            margin: 0 auto;
            background-color: #ffffff;
            min-height: 100vh;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            position: relative;
        }
        /* Custom scrollbar to look like mobile even on desktop */
        ::-webkit-scrollbar {
            width: 4px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="mobile-container pb-20">
        @yield('content')
    </div>
</body>
</html>
