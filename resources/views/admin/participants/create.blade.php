@extends('layouts.admin')

@section('header_title', 'Tambah Peserta')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('participants.index') }}" class="text-slate-500 hover:text-slate-800 flex items-center gap-2 text-sm font-medium transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-8">
        <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Input Peserta Manual</h2>
        
        <!-- Info Box -->
        <div class="mb-6 bg-blue-50 text-blue-800 p-4 rounded-lg text-sm flex gap-3 border border-blue-100">
            <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
            <p>Peserta yang ditambahkan di sini akan otomatis mendapatkan email berisi E-Ticket & QR Code.</p>
        </div>

        <form action="{{ route('participants.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Input Nama -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Fadli"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition placeholder:text-slate-400">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Input Email -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@kantor.com"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition placeholder:text-slate-400">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

               <!-- Input Kategori (Fixed Style for Admin) -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kategori Undangan</label>
                <div class="relative">
                    <!-- Perbaikan: Menggunakan bg-white dan text-slate-700 agar sesuai tema Admin -->
                    <select name="category" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white text-slate-700 appearance-none cursor-pointer">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih Kategori</option>
                        
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('category') == $cat->name ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    
                    <!-- Icon Chevron -->
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </div>
                </div>
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            
                                    

            <!-- Tombol Aksi -->
            <div class="pt-6 flex justify-end gap-3 border-t border-slate-100 mt-6">
                <a href="{{ route('participants.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-600 font-bold hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-600/20 flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection