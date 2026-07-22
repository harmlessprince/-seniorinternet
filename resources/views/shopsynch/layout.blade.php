<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSynch - @yield('title', 'Smart Order Links')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.0/dist/cdn.min.js"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Tailwind Configuration for ShopSynch -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10b981', // Emerald 500 for trust
                        primary_dark: '#047857', // Emerald 700
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-200 antialiased font-sans">
    <!-- Mobile First Container -->
    <div class="max-w-md mx-auto min-h-screen bg-gray-50 text-gray-900 relative shadow-2xl flex flex-col">
        @yield('content')
    </div>
</body>
</html>
