@extends('layouts.admin')

@section('header_title', 'Edit Kategori')

@section('content')
<div class="max-w-md mx-auto">
    
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('categories.index') }}" class="text-slate-500 hover:text-slate-800 flex items-center gap-2 text-sm font-medium transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">
            Edit Data Kategori
        </h2>

        <!-- Form Update -->
        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Warna -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Warna Label</label>
                <select name="color" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white cursor-pointer">
                    @php
                        $colors = ['gray', 'blue', 'purple', 'red', 'green', 'yellow', 'pink', 'indigo'];
                    @endphp
                    @foreach($colors as $color)
                        <option value="{{ $color }}" {{ old('color', $category->color) == $color ? 'selected' : '' }}>
                            {{ ucfirst($color) }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-slate-400 mt-1">Warna ini akan tampil di tabel peserta & ID Card.</p>
                @error('color') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 flex justify-end gap-3 border-t border-slate-100 mt-2">
                <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 font-bold hover:bg-slate-50 transition text-sm">Batal</a>
                <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-600/20 text-sm flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection