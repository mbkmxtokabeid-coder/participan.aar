@extends('layouts.admin')

@section('header_title', 'Data Peserta')

@section('content')
<div class="space-y-6">
    
    <!-- Toolbar: Search & Filter -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/email..." 
                    class="pl-9 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none w-full md:w-64">
            </div>
            
            <!-- Filter Kategori (Dinamis) -->
            <select name="category" onchange="this.form.submit()" class="py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

             <select name="status" onchange="this.form.submit()" class="py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                <option value="">Semua Status</option>
                <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Sudah Hadir</option>
                <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Hadir</option>
            </select>
        </form>

        <a href="{{ route('participants.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition shadow-lg shadow-blue-600/20">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Manual
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-4 text-center w-12">No.</th>
                        <th class="px-6 py-4">Nama Peserta</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Kursi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($participants as $p)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-4 text-center font-medium text-slate-400">
                            {{ ($participants->currentPage() - 1) * $participants->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">{{ $p->name }}</div>
                            <div class="text-xs text-slate-400">{{ $p->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $catData = $categories->firstWhere('name', $p->category);
                                $color = $catData ? $catData->color : 'gray';
                                $c = $color == 'gray' ? 'slate' : $color;
                            @endphp

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border 
                                bg-{{ $c }}-100 text-{{ $c }}-700 border-{{ $c }}-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{ $c }}-500"></span>
                                {{ $p->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($p->table)
                                <div class="font-bold text-slate-700">{{ $p->table->name }}</div>
                                <div class="text-xs text-slate-500">Kursi {{ $p->seat_number }}</div>
                            @else
                                <span class="text-slate-400 italic text-xs">Belum diatur</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($p->is_checked_in)
                                <div class="flex flex-col items-center justify-center">
                                    <span class="inline-flex items-center gap-1 text-green-600 font-bold text-xs bg-green-50 px-2 py-1 rounded-full border border-green-200">
                                        <i data-lucide="check" class="w-3 h-3"></i> Hadir
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-1 font-medium">
                                        {{ $p->checked_in_at ? \Carbon\Carbon::parse($p->checked_in_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}
                                    </div>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1 text-slate-400 font-medium text-xs bg-slate-50 px-2 py-1 rounded-full border border-slate-200">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Belum Hadir
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <!-- Tombol Cetak ID Card -->
                                <a href="{{ route('participants.idcard', $p->id) }}" target="_blank" title="Cetak ID Card"
                                   class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition border border-indigo-200">
                                    <i data-lucide="id-card" class="w-4 h-4"></i>
                                </a>

                                <!-- Tombol Lihat Tiket -->
                                <a href="{{ route('ticket.show', $p->qr_code_string) }}" target="_blank" title="Lihat E-Tiket" 
                                   class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition">
                                    <i data-lucide="qr-code" class="w-4 h-4"></i>
                                </a>
                                
                                <!-- Tombol Edit -->
                                <a href="{{ route('participants.edit', $p->id) }}" title="Edit Data"
                                   class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition border border-amber-200">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('participants.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition border border-red-200">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            <i data-lucide="users" class="w-12 h-12 mx-auto mb-3 opacity-20"></i>
                            <p>Belum ada data peserta.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $participants->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- 
    [TAILWIND SAFELIST COLORS]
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