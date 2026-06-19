<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - EventFlow</title>

    <!-- Scripts & Styles -->
    
   
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Icon Library -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    @stack('styles')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR (Navigasi Kiri) -->
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shadow-2xl z-20 flex-shrink-0 transition-all duration-300">
            <!-- 1. Logo Area -->
            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <div class="font-bold text-white text-lg tracking-tight flex items-center gap-2">
                    <i data-lucide="layout-grid" class="w-5 h-5 text-blue-500"></i>
                    Tokabe.id
                </div>
            </div>

            <!-- 2. Menu Links -->
            <nav class="flex-1 py-6 px-3 space-y-1 overflow-y-auto">
                <div class="px-3 mb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    Main Menu
                </div>

                <!-- Link: Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Link: Data Peserta -->
                <a href="{{ route('participants.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin.participants.*') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Data Peserta</span>
                </a>

                <!-- Link: Floor Plan -->
                <a href="{{ route('floorplan') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin.floorplan') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="map" class="w-5 h-5"></i>
                    <span>Floor Plan</span>
                </a>

                <a href="{{ route('checkin.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin.checkin.*') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="scan-line" class="w-5 h-5"></i>
                    <span>Counter Check-in</span>
                </a>

                <div class="mt-8 px-3 mb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    System
                </div>
                
                 <a href="{{ route('categories.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="tags" class="w-5 h-5"></i>
                    <span>Kategori Tiket</span>
                </a>
                
                <a href="{{route('settings.index')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span>Pengaturan</span>
                </a>
            </nav>

            <!-- 3. User Footer (Logout) -->
            <div class="p-4 border-t border-slate-800 bg-slate-900">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 border border-slate-700"></div>
                    <div class="overflow-hidden flex-1">
                        <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
                        <form method="POST" action="{{ route('logout') }}" class="mt-0.5">
                            @csrf
                            <button type="submit" class="text-[10px] text-red-400 hover:text-red-300 text-left flex items-center gap-1">
                                <i data-lucide="log-out" class="w-3 h-3"></i> Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- WRAPPER KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            
            <!-- NAVBAR (Top Bar) -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 shadow-sm z-10 flex-shrink-0">
                <h1 class="text-xl font-bold text-slate-800 capitalize flex items-center gap-2">
                    @yield('header_title', 'Dashboard')
                </h1>
                
               <div class="flex items-center gap-4">
                <div class="hidden md:flex flex-col items-end mr-2">
                    <span class="text-xs font-bold text-slate-700">
                        {{ now()->setTimezone('Asia/Jakarta')->format('l, d M Y') }}
                    </span>
                    <span class="text-[10px] font-bold text-slate-700 ">
                        {{ now()->setTimezone('Asia/Jakarta')->format('H:i:s') }} 
                    </span>
                    <span class="text-[10px] text-slate-500">Server Time</span>
                </div>
            </div>

            </header>

            <!-- AREA KONTEN DINAMIS -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-6 md:p-8">
                <!-- Flash Messages (Notifikasi Sukses/Gagal) -->
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r shadow-sm flex items-center gap-2" role="alert">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Di sini konten halaman lain akan masuk -->
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Initialize Icons -->
    <script>
        lucide.createIcons();
    </script>
    
    @stack('scripts')
</body>
</html>