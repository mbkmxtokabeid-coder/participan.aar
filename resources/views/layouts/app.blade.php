<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Selamat Datang') - EventFlow</title>

    <!-- SAMA SEPERTI ADMIN: Panggil Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-900 text-white font-sans antialiased">

    <!-- Navbar Sederhana -->
    <nav class="border-b border-white/10 bg-slate-900/50 backdrop-blur fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                   
                    <span class="font-bold text-xl tracking-tight"></span>
                </div>
                <div class="flex gap-4">
                    <!-- Tombol Login untuk Admin -->
                    
                </div>
            </div>
        </div>
    </nav>

    <!-- Content Wrapper -->
    <main class="pt-16 min-h-screen flex flex-col">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-8 text-center text-slate-500 text-sm border-t border-white/10">
        &copy; {{ date('Y') }} EventFlow System. Tokabe.id All rights reserved.
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>