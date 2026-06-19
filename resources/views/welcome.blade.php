@extends('layouts.app')

@section('title', $event->event_name ?? 'Registrasi Event')

@section('content')
<!-- Tambahkan bg-slate-900 agar tetap gelap meskipun tidak ada gambar background -->
<div class="flex-1 flex items-center justify-center relative overflow-hidden p-6 min-h-screen">
    
    <!-- Background Decoration (Default Blob) -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] -z-10"></div>

    <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center z-10">
        
        <!-- Left Side: Teks Promosi & Logo -->
        <div class="space-y-6">
            
            <!-- [MODIFIKASI] KV Image sebagai Logo di atas -->
            @if(isset($event->kv_image) && $event->kv_image)
                <div class="mb-6">
                     <img src="{{ asset('storage/' . $event->kv_image) }}" alt="Event Logo" class="h-24 md:h-32 w-auto object-contain rounded-lg shadow-lg border border-white/10 bg-white/5 p-2">
                </div>
            @endif

            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                Registrasi Dibuka
            </div>
            
            <h1 class="text-5xl md:text-6xl font-bold leading-tight text-white">
                <!-- Menampilkan Nama Event dari Database -->
                {{ $event->event_name ?? 'Corporate Gala Dinner' }}
            </h1>
            
            <p class="text-slate-400 text-lg leading-relaxed">
                <!-- Menampilkan Deskripsi dari Database -->
                {{ $event->event_description ?? 'Bergabunglah bersama kami di malam apresiasi. Silakan isi data diri Anda untuk mendapatkan E-Ticket dan nomor meja.' }}
            </p>

            <div class="flex gap-4 text-sm text-slate-300 pt-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-5 h-5 text-blue-500"></i>
                    <!-- Lokasi Dinamis -->
                    {{ $event->event_location ?? 'Grand Ballroom Hotel Mulia' }}
                </div>
                <div class="flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5 text-blue-500"></i>
                    <!-- Tanggal Dinamis -->
                    {{ isset($event->event_date) ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>

        <!-- Right Side: Form Registrasi -->
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-2xl shadow-2xl">
            
            @if(session('success'))
                <!-- Tampilan Jika Berhasil Daftar -->
                <div class="text-center py-8 animate-in fade-in zoom-in duration-500">
                    <div class="w-20 h-20 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center mx-auto mb-4 border border-green-500/30">
                        <i data-lucide="check-circle" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Registrasi Berhasil!</h3>
                    <p class="text-slate-400 mb-6">Terima kasih, <span class="text-white font-bold">{{ session('name') }}</span>.<br>E-Tiket & QR Code telah dikirim ke email Anda.</p>
                    <button onclick="window.location.href='{{ route('home') }}'" class="w-full py-3 bg-white text-slate-900 font-bold rounded-lg hover:bg-slate-200 transition">
                        Kembali
                    </button>
                </div>
            @else
                <!-- Form Input -->
                <h2 class="text-xl font-bold text-white mb-6">Formulir Peserta</h2>
                
                <form action="{{ route('participant.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <!-- Input Nama -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Isi Nama Lengkap Anda" 
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Email -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Isi Email Aktif anda" 
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                  <!-- Input Kategori (DINAMIS DARI DATABASE) -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-300 ml-1">Kategori Undangan</label>
                            <div class="relative">
                                <!-- FIX: Menggunakan bg-slate-800 (Solid) agar warnanya sama dengan dropdown option saat dibuka -->
                                <select name="category" class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-5 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition appearance-none cursor-pointer">
                                    <option value="" disabled {{ old('category') ? '' : 'selected' }} class="bg-slate-800 text-slate-400">Pilih Kategori</option>
                                    
                                    <!-- Looping Kategori dari Database -->
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->name }}" {{ old('category') == $cat->name ? 'selected' : '' }} class="bg-slate-800 text-white">
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach

                                </select>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                    <i data-lucide="chevron-down" class="w-5 h-5"></i>
                                </div>
                            </div>
                            @error('category')
                                <p class="text-red-500 text-xs ml-1">{{ $message }}</p>
                            @enderror
                        </div>
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-lg shadow-blue-600/20 transition transform active:scale-95 mt-4 flex justify-center items-center gap-2">
                        <span>Dapatkan Tiket Masuk</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            @endif

        </div>
    </div>
</div>
@endsection