@extends('layouts.admin')

@section('header_title', 'Manajemen Kategori')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- BAGIAN CREATE: Form Tambah Kategori -->
    <div class="md:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-5 h-5 text-blue-600"></i>
                Tambah Kategori
            </h3>
            
            <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Media / Sponsor" 
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Warna Label</label>
                    <select name="color" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition bg-white cursor-pointer">
                        <option value="gray">Abu-abu (Default)</option>
                        <option value="blue">Biru</option>
                        <option value="purple">Ungu</option>
                        <option value="red">Merah</option>
                        <option value="green">Hijau</option>
                        <option value="yellow">Kuning</option>
                        <option value="pink">Pink</option>
                        <option value="indigo">Indigo</option>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">Warna ini akan tampil di tabel peserta & ID Card.</p>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition shadow-md flex justify-center items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan
                </button>
            </form>
        </div>
    </div>

    <!-- BAGIAN LIST: Daftar Kategori -->
    <div class="md:col-span-2">
        @if(session('error'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded shadow-sm text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase font-bold text-xs">
                    <tr>
                        <th class="px-6 py-3">Nama Kategori</th>
                        <th class="px-6 py-3">Warna / Preview</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($categories as $category)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-3 font-medium text-slate-800">{{ $category->name }}</td>
                        <td class="px-6 py-3">
                            {{-- Logic untuk mengubah gray jadi slate agar sesuai palet Tailwind modern --}}
                            @php
                                $c = $category->color == 'gray' ? 'slate' : $category->color;
                            @endphp
                            <span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-bold bg-{{ $c }}-100 text-{{ $c }}-700 border border-{{ $c }}-200">
                                <span class="w-2 h-2 rounded-full bg-{{ $c }}-500"></span>
                                {{ ucfirst($category->color) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <!-- Tombol Edit -->
                               <a href="{{ route('categories.edit', $category->id) }}" class="p-1.5 bg-amber-50 text-amber-600 rounded hover:bg-amber-100 border border-amber-200 transition" title="Edit">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 bg-red-50 text-red-600 rounded hover:bg-red-100 border border-red-200 transition" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($categories->isEmpty())
                <div class="p-8 text-center text-slate-400">
                    <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                    <p>Belum ada kategori.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- 
    [TAILWIND SAFELIST]
    Komentar ini bertujuan agar Tailwind mendeteksi class-class warna dinamis ini 
    dan meng-generate CSS-nya saat build (npm run build/dev).
    
    bg-slate-100 text-slate-700 border-slate-200 bg-slate-500
    bg-gray-100 text-gray-700 border-gray-200 bg-gray-500
    bg-blue-100 text-blue-700 border-blue-200 bg-blue-500
    bg-purple-100 text-purple-700 border-purple-200 bg-purple-500
    bg-red-100 text-red-700 border-red-200 bg-red-500
    bg-green-100 text-green-700 border-green-200 bg-green-500
    bg-yellow-100 text-yellow-700 border-yellow-200 bg-yellow-500
    bg-pink-100 text-pink-700 border-pink-200 bg-pink-500
    bg-indigo-100 text-indigo-700 border-indigo-200 bg-indigo-500
--}}

@endsection