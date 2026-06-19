@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('header_title', 'Ringkasan Event')

@section('content')
    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Peserta -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:border-blue-300 transition group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-slate-400">Total</span>
            </div>
            <div class="text-3xl font-bold text-slate-800 mb-1">{{ $totalParticipants ?? 0 }}</div>
            <div class="text-sm text-slate-500">Tamu Terdaftar</div>
        </div>

        <!-- Check-in -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:border-green-300 transition group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-green-50 text-green-600 rounded-lg group-hover:bg-green-600 group-hover:text-white transition">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Live</span>
            </div>
            <div class="text-3xl font-bold text-slate-800 mb-1">{{ $checkedInCount ?? 0 }}</div>
            <div class="text-sm text-slate-500">Tamu Hadir</div>
        </div>

        <!-- Seated -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:border-purple-300 transition group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-purple-50 text-purple-600 rounded-lg group-hover:bg-purple-600 group-hover:text-white transition">
                    <i data-lucide="armchair" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-bold text-slate-400">Arrangement</span>
            </div>
            <div class="text-3xl font-bold text-slate-800 mb-1">{{ $seatedCount ?? 0 }}</div>
            <div class="text-sm text-slate-500">Sudah Dapat Kursi</div>
        </div>
        
        <!-- Okupansi -->
         <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:border-amber-300 transition group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-lg group-hover:bg-amber-600 group-hover:text-white transition">
                    <i data-lucide="pie-chart" class="w-6 h-6"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-slate-800 mb-1">
                {{ ($totalSeats ?? 0) > 0 ? round(($occupiedSeats ?? 0) / $totalSeats * 100) : 0 }}%
            </div>
            <div class="text-sm text-slate-500">Kapasitas Ruangan Terisi</div>
        </div>
    </div>

    <!-- Tabel Peserta Terbaru -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div>
                <h3 class="font-bold text-lg text-slate-800">Registrasi Terbaru</h3>
                <p class="text-sm text-slate-400">5 tamu yang baru saja mendaftar.</p>
            </div>
            <a href="{{ route('participants.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1 hover:underline">
                Lihat Semua <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Waktu Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($recentParticipants ?? [] as $p)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">{{ $p->name }}</div>
                            <div class="text-xs text-slate-500">{{ $p->email }}</div>
                        </td>
                       <td class="px-6 py-4">
                            <!-- [UPDATE] Badge Kategori Dinamis -->
                            @php
                                // Mencari data kategori berdasarkan nama yang tersimpan di participant
                                $catData = $categories->firstWhere('name', $p->category);
                                // Default warna gray jika kategori tidak ditemukan (misal data lama)
                                $color = $catData ? $catData->color : 'gray';
                                // Map gray ke slate agar konsisten
                                $c = $color == 'gray' ? 'slate' : $color;
                            @endphp

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border 
                                bg-{{ $c }}-100 text-{{ $c }}-700 border-{{ $c }}-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{ $c }}-500"></span>
                                {{ $p->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($p->is_checked_in)
                                <span class="inline-flex items-center gap-1.5 text-green-700 font-bold bg-green-50 px-2 py-1 rounded text-xs border border-green-200">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i> Hadir
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-slate-400 font-medium bg-slate-50 px-2 py-1 rounded text-xs border border-slate-200">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Menunggu
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500 font-mono text-xs">
                            {{ $p->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mb-3">
                                    <i data-lucide="inbox" class="w-6 h-6 text-slate-400"></i>
                                </div>
                                <p>Belum ada data peserta.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection