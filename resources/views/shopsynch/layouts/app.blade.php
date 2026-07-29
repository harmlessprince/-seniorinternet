<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'ShopSynch')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* light gray background to contrast with the mobile wrapper */
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="antialiased text-gray-800 h-screen w-screen overflow-hidden flex justify-center items-center">

    <!-- Mobile-First Wrapper -->
    <div class="max-w-md mx-auto min-h-screen relative bg-white shadow-lg overflow-x-hidden flex flex-col w-full h-full sm:h-[844px] sm:w-[390px] sm:rounded-3xl sm:border-4 sm:border-gray-900 sm:overflow-hidden">

        <!-- Header -->
        @hasSection('header')
            @yield('header')
        @endif

        <!-- Main Content -->
        <main class="flex-grow overflow-y-auto no-scrollbar relative flex flex-col">
            @yield('content')
        </main>

        <!-- Footer / Bottom Navigation -->
        @hasSection('footer')
            @yield('footer')
        @endif

    </div>

</body>
</html>
