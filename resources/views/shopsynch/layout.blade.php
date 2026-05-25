<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopSynch')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-200">
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 flex flex-col shadow-lg overflow-hidden">
        <main class="flex-grow overflow-y-auto">
            @yield('content')
        </main>

        @if(!isset($hideNav) || !$hideNav)
            @include('shopsynch.partials.bottom-nav')
        @endif
    </div>
</body>
</html>
