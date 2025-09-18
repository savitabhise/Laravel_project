<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office Management</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS Animate on Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js']) {{-- if using Vite --}}
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <header class="bg-white shadow sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-6 py-4">
            <a href="/" class="text-2xl font-bold text-indigo-600">OfficeMgmt</a>
            <nav class="space-x-6 hidden md:flex">
                <a href="{{ route('companies.index') }}" class="hover:text-indigo-600">Companies</a>
                <a href="{{ route('employees.index') }}" class="hover:text-indigo-600">Employees</a>
            </nav>
        </div>
    </header>

    <!-- Page Content -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-8">
        <div class="container mx-auto text-center py-4 text-gray-500">
            © {{ date('Y') }} Office Management System
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>
