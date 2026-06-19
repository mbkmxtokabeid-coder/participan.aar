@extends('layouts.admin')

@section('title', 'Floor Plan Arrangement')
@section('header_title', 'Pengaturan Tempat Duduk')

@section('content')
<div class="flex flex-col lg:flex-row h-[calc(100vh-8rem)] gap-6 overflow-hidden">
    
    <!-- KOLOM KIRI: LIST PESERTA (Sidebar) -->
    <div class="w-full lg:w-1/3 bg-white border border-slate-200 rounded-xl flex flex-col shadow-sm flex-shrink-0 transition-all duration-300" id="sidebarPanel">
        <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="list" class="w-4 h-4"></i> Waiting List
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Total: {{ $unseatedParticipants->count() }} orang</p>
            </div>
            <!-- Sekedar hiasan search -->
            <div class="p-2 text-slate-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto" id="unseated-list">
            @if($unseatedParticipants->count() > 0)
                <table class="w-full text-left text-sm">
                    <thead class="bg-white sticky top-0 z-10 shadow-sm text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 border-b border-slate-100">Nama Peserta</th>
                            <th class="px-4 py-3 border-b border-slate-100 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($unseatedParticipants as $p)
                            <tr class="hover:bg-slate-50 transition group" id="row-{{ $p->id }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-500 group-hover:bg-blue-100 group-hover:text-blue-600 transition">
                                            {{ substr($p->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 line-clamp-1">{{ $p->name }}</div>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold border 
                                                    {{ $p->category == 'VVIP' ? 'bg-amber-50 text-amber-700 border-amber-100' : 
                                                    ($p->category == 'VIP' ? 'bg-blue-50 text-blue-700 border-blue-100' : 
                                                    'bg-slate-50 text-slate-600 border-slate-100') }}">
                                                    {{ $p->category }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button 
                                        onclick="openSeatingModal('{{ $p->id }}', '{{ $p->name }}', '{{ $p->category }}')"
                                        class="p-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-800 hover:text-white hover:border-slate-800 rounded-lg transition shadow-sm"
                                        title="Atur Kursi"
                                    >
                                        <i data-lucide="armchair" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="flex flex-col items-center justify-center h-64 text-slate-400 text-sm">
                    <div class="w-12 h-12 bg-green-50 text-green-500 rounded-full flex items-center justify-center mb-3">
                        <i data-lucide="check" class="w-6 h-6"></i>
                    </div>
                    Semua tamu sudah dapat kursi.
                </div>
            @endif
        </div>
    </div>

    <!-- KOLOM KANAN: FLOORPLAN CONTAINER -->
    <div id="floorplanContainer" class="flex-1 bg-slate-100 border border-slate-200 rounded-xl relative overflow-hidden flex flex-col transition-all duration-300">
        
        <!-- TOAST NOTIFICATION -->
        <div id="actionToast" class="absolute top-6 left-1/2 transform -translate-x-1/2 bg-slate-800 text-white px-6 py-3 rounded-full shadow-2xl z-[100] flex items-center gap-3 transition-all duration-300 opacity-0 translate-y-[-20px] pointer-events-none">
            <div class="bg-green-500 rounded-full p-1"><i data-lucide="check" class="w-3 h-3 text-white"></i></div>
            <span class="text-sm font-bold" id="toastMessage">Berhasil!</span>
        </div>

        <!-- STATE 1: PLACEHOLDER (TOMBOL TENGAH) -->
        <div id="floorplanPlaceholder" class="flex flex-col items-center justify-center h-full w-full bg-slate-50">
            <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-6 shadow-sm">
                <i data-lucide="map" class="w-10 h-10"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Lihat Denah Ruangan</h3>
            <p class="text-slate-500 mb-6 text-center max-w-sm">Klik tombol di bawah untuk membuka denah dalam mode layar penuh dan mengatur layout meja.</p>
            <button onclick="enterFullscreenMode()" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-600/20 transition transform hover:scale-105 flex items-center gap-2">
                <i data-lucide="maximize" class="w-5 h-5"></i> Buka Mode Fullscreen
            </button>
        </div>

        <!-- STATE 2: CONTENT (HIDDEN BY DEFAULT, SHOWN ON FULLSCREEN) -->
        <div id="floorplanContent" class="hidden flex-col h-full w-full bg-slate-100">
            
            <!-- Toolbar -->
            <div class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-20 shadow-sm flex-shrink-0">
                <div class="flex items-center gap-4">
                    <h3 class="font-bold text-slate-800 text-lg flex items-center gap-2">
                        <i data-lucide="map" class="w-5 h-5 text-blue-600"></i> Denah Ruangan
                    </h3>
                    <div class="h-6 w-px bg-slate-300"></div>
                </div>
                
                <div class="flex items-center gap-3">
                    <button onclick="toggleLayoutMode()" id="btnLayoutMode" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                        <i data-lucide="move" class="w-4 h-4"></i> Atur Layout
                    </button>
                    <button onclick="openAddTableModal()" class="bg-slate-900 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4"></i> Meja Baru
                    </button>
                    <button onclick="exitFullscreenMode()" class="ml-2 p-2 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg transition" title="Keluar">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Canvas Area -->
            <!-- Ubah dari Grid ke Relative Canvas agar posisi Absolute bisa bekerja -->
            <div id="floorCanvas" class="flex-1 overflow-auto relative bg-slate-100 transition-colors duration-300" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 24px 24px;">
                
                <!-- Container Meja: Gunakan Min-Height/Width agar bisa scroll jika meja jauh -->
                <div id="tablesGrid" class="relative min-w-[1500px] min-h-[1500px] p-12 transition-all">
                    @foreach($tables as $table)
                        <!-- Tambahkan style absolute, tapi posisi left/top dihandle JS -->
                        <div class="table-wrapper absolute flex flex-col items-center group transition-transform duration-200" id="table-wrapper-{{ $table->id }}">
                            
                            <!-- Header Meja (Nama & Aksi) -->
                            <div class="mb-4 flex items-center gap-2 z-10">
                                <div class="bg-white px-4 py-1.5 rounded-full shadow-sm border border-slate-200 font-bold text-slate-700 text-sm cursor-pointer hover:bg-blue-50 transition"
                                     onclick="openTableDetail('{{ $table->id }}', '{{ $table->name }}', {{ json_encode($table->participants) }})">
                                    {{ $table->name }}
                                </div>
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-1 action-buttons">
                                    <button onclick="openEditTableModal('{{ $table->id }}', '{{ $table->name }}', '{{ $table->capacity }}', '{{ $table->type }}')" class="p-1.5 bg-white border border-slate-200 rounded-full text-slate-500 hover:text-blue-600 shadow-sm"><i data-lucide="edit-2" class="w-3 h-3"></i></button>
                                    <button onclick="deleteTable('{{ $table->id }}')" class="p-1.5 bg-white border border-slate-200 rounded-full text-slate-500 hover:text-red-600 shadow-sm"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
                                </div>
                            </div>

                            <!-- Visual Meja -->
                            <div class="table-visual relative shadow-xl flex items-center justify-center cursor-pointer hover:scale-105 transition-transform duration-300
                                @if($table->type === 'round') w-48 h-48 rounded-full border-[6px] border-amber-200 bg-amber-50
                                @elseif($table->type === 'classroom') w-72 h-24 rounded-lg border-[6px] border-slate-300 bg-white
                                @else w-64 h-32 rounded-2xl border-[6px] border-slate-300 bg-white @endif"
                                onclick="openTableDetail('{{ $table->id }}', '{{ $table->name }}', {{ json_encode($table->participants) }})">
                                
                                @if($table->type === 'round') <div class="w-14 h-14 rounded-full bg-amber-100 border border-amber-200 flex items-center justify-center text-[10px] text-amber-800/50 font-serif italic select-none">Flower</div>
                                @elseif($table->type === 'classroom') <div class="text-[9px] text-slate-300 font-bold tracking-widest uppercase border-b-2 border-slate-100 w-full text-center pb-1 select-none">Front</div>
                                @else <div class="text-[10px] text-slate-300 font-bold tracking-widest uppercase select-none">Table</div> @endif

                                @for($i = 1; $i <= $table->capacity; $i++)
                                    @php
                                        $occupant = $table->participants->where('seat_number', $i)->first();
                                        $style = '';
                                        if ($table->type === 'round') {
                                            $angle = ($i-1) * (360 / $table->capacity);
                                            $style = "transform: rotate({$angle}deg) translate(110px) rotate(-{$angle}deg);";
                                        } elseif ($table->type === 'classroom') {
                                            $offset = ($i - 1) - ($table->capacity - 1) / 2;
                                            $x = $offset * 45; $style = "transform: translate({$x}px, 60px);";
                                        } else {
                                            $half = ceil($table->capacity / 2);
                                            if ($i <= $half) { $offset = ($i - 1) - ($half - 1) / 2; $x = $offset * 50; $style = "transform: translate({$x}px, -75px);"; }
                                            else { $offset = ($i - $half - 1) - ($half - 1) / 2; $x = $offset * 50; $style = "transform: translate({$x}px, 75px);"; }
                                        }
                                    @endphp
                                    <div class="seat-item absolute w-10 h-10 rounded-full border-2 flex items-center justify-center text-[10px] font-bold shadow-sm z-20 transition-transform duration-200
                                        {{ $occupant ? 'bg-blue-600 border-blue-700 text-white hover:scale-125 hover:z-30 hover:shadow-lg' : 'bg-white border-slate-300 text-slate-300' }}"
                                        style="{{ $style }} top: 50%; left: 50%; margin-top: -20px; margin-left: -20px;"
                                        title="{{ $occupant ? $occupant->name : 'Kosong' }}"
                                        onclick="event.stopPropagation(); @if($occupant) showOccupantInfo('{{ $occupant->name }}', '{{ $occupant->email }}', '{{ $occupant->category }}', '{{ $table->name }}', '{{ $i }}') @endif">
                                        {{ $occupant ? substr($occupant->name, 0, 1) : $i }}
                                    </div>
                                @endfor
                            </div>
                            <!-- Handle Geser -->
                            <div class="move-handle hidden absolute inset-0 cursor-move z-30 bg-blue-500/10 border-2 border-dashed border-blue-400 rounded-3xl items-center justify-center backdrop-blur-[2px]">
                                <div class="bg-blue-600 text-white px-3 py-1.5 rounded-full text-sm font-bold shadow-lg flex items-center gap-2 transform scale-110">
                                    <i data-lucide="move" class="w-4 h-4"></i> Geser
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ================= MODALS (Semua dalam container agar support Fullscreen) ================= -->
        
        <!-- Modal Detail Meja -->
        <div id="tableDetailModal" class="fixed inset-0 z-[70] hidden transition-opacity duration-300 opacity-0" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeTableDetail()"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-2xl transition-all scale-95 duration-300 w-full max-w-lg" id="tableDetailCard">
                    <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-3">
                        <h3 class="text-lg font-bold text-slate-900" id="detailModalTitle">Detail Meja</h3>
                        <button onclick="closeTableDetail()" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
                    </div>
                    <div id="tableParticipantsList" class="space-y-2 max-h-[60vh] overflow-y-auto pr-1"></div>
                    <div class="mt-4 pt-4 border-t border-slate-100 text-center">
                        <button onclick="closeTableDetail()" class="text-sm text-blue-600 hover:underline font-medium">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Info Peserta -->
        <div id="occupantModal" class="fixed inset-0 z-[80] hidden transition-opacity duration-300 opacity-0" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeOccupantModal()"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-2xl transition-all scale-95 duration-300 w-full max-w-sm" id="occupantCard">
                    <button onclick="closeOccupantModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-lg mb-4 ring-4 ring-blue-50" id="detailInitial">A</div>
                        <h3 class="text-xl font-bold text-slate-800 mb-1" id="detailName">Nama</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 mb-4" id="detailCategory">VIP</span>
                        <div class="w-full bg-slate-50 rounded-xl p-4 border border-slate-100 text-sm space-y-2">
                            <div class="flex justify-between"><span class="text-slate-500">Email</span><span class="font-medium text-slate-800" id="detailEmail">email</span></div>
                            <div class="flex justify-between border-t border-slate-200 pt-2"><span class="text-slate-500">Lokasi</span><span class="font-bold text-blue-600" id="detailLocation">Lokasi</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Form (Tambah/Edit) -->
        <div id="tableFormModal" class="fixed inset-0 z-[70] hidden" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/75 backdrop-blur-sm" onclick="closeTableFormModal()"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-md transform rounded-2xl bg-white p-6 shadow-xl transition-all">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2" id="formModalTitle">
                        <i data-lucide="plus-circle" class="w-5 h-5 text-blue-600"></i> Tambah Meja Baru
                    </h3>
                    <form id="tableForm">
                        <input type="hidden" id="editTableId" value="">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Meja</label>
                                <input type="text" id="tableName" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Meja Regular C">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe</label>
                                    <select id="tableType" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                        <option value="rect">Persegi (Rect)</option>
                                        <option value="round">Bulat (Round)</option>
                                        <option value="classroom">Classroom (Satu Sisi)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas</label>
                                    <input type="number" id="tableCapacity" value="6" min="1" max="12" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" onclick="closeTableFormModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">Batal</button>
                            <button type="button" onclick="submitTableForm()" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-md">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Assign Seat -->
        <div id="seatingModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
             <div class="fixed inset-0 bg-slate-900/75 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
             <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-6xl h-[90vh] flex flex-col">
                        <div class="bg-white px-6 py-4 border-b border-slate-200 flex justify-between items-center z-20 shadow-sm">
                            <div><h3 class="text-lg font-bold leading-6 text-slate-900">Pilih Kursi</h3>
                            <p class="text-sm text-slate-500">Menempatkan: <span id="modalParticipantName" class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">Nama</span></p></div>
                            <button type="button" class="text-slate-400 hover:text-slate-500 focus:outline-none" onclick="closeModal()"><i data-lucide="x" class="w-6 h-6"></i></button>
                        </div>
                        <div class="flex-1 overflow-auto bg-slate-100 p-8 relative" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 24px 24px;">
                             <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-24 min-w-[800px] pb-20 justify-items-center" id="assignModalGrid">
                                @foreach($tables as $table)
                                    <div class="relative flex flex-col items-center group">
                                        <div class="mb-6 bg-white px-4 py-1.5 rounded-full shadow-sm border border-slate-200 font-bold text-slate-700 text-sm z-10 flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full {{ $table->participants->count() >= $table->capacity ? 'bg-red-500' : 'bg-green-500' }}"></span> {{ $table->name }}
                                        </div>
                                        <div class="relative shadow-xl flex items-center justify-center @if($table->type === 'round') w-56 h-56 rounded-full border-[6px] border-amber-200 bg-amber-50 @elseif($table->type === 'classroom') w-80 h-24 rounded-lg border-[6px] border-slate-300 bg-white @else w-72 h-36 rounded-2xl border-[6px] border-slate-300 bg-white @endif">
                                            @for($i = 1; $i <= $table->capacity; $i++)
                                                @php $occupant = $table->participants->where('seat_number', $i)->first(); 
                                                $style = ''; if ($table->type === 'round') { $angle = ($i-1) * (360 / $table->capacity); $style = "transform: rotate({$angle}deg) translate(125px) rotate(-{$angle}deg);"; } elseif ($table->type === 'classroom') { $offset = ($i - 1) - ($table->capacity - 1) / 2; $x = $offset * 50; $style = "transform: translate({$x}px, 60px);"; } else { $half = ceil($table->capacity / 2); if ($i <= $half) { $offset = ($i - 1) - ($half - 1) / 2; $x = $offset * 60; $style = "transform: translate({$x}px, -90px);"; } else { $offset = ($i - $half - 1) - ($half - 1) / 2; $x = $offset * 60; $style = "transform: translate({$x}px, 90px);"; } }
                                                @endphp
                                                <button type="button" onclick="selectSeat(this, '{{ $table->id }}', '{{ $i }}', '{{ $occupant ? 'occupied' : 'empty' }}')" class="absolute w-12 h-12 rounded-full border-2 flex items-center justify-center text-[10px] font-bold transition-all shadow-md z-20 {{ $occupant ? 'bg-slate-200 border-slate-300 text-slate-400 cursor-not-allowed grayscale' : 'bg-white border-green-500 text-green-600 hover:bg-green-500 hover:text-white hover:scale-110 cursor-pointer shadow-green-100 hover:shadow-green-300 animate-in fade-in zoom-in' }}" style="{{ $style }} top: 50%; left: 50%; margin-top: -24px; margin-left: -24px;" {{ $occupant ? 'disabled' : '' }}>{{ $occupant ? substr($occupant->name, 0, 1) : $i }}</button>
                                            @endfor
                                        </div>
                                    </div>
                                @endforeach
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    const STORAGE_KEY = 'floorplan_positions';

    // --- ON LOAD: RESTORE POSITIONS & TOAST ---
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Toast
        const msg = localStorage.getItem('floorplanActionMessage');
        if (msg) {
            showToast(msg);
            localStorage.removeItem('floorplanActionMessage');
        }

        // 2. Restore Positions from LocalStorage
        restoreLayout();
    });

    function showToast(message) {
        const toast = document.getElementById('actionToast');
        document.getElementById('toastMessage').innerText = message;
        toast.classList.remove('opacity-0', 'translate-y-[-20px]');
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-[-20px]');
        }, 3000);
    }

    // --- POSITIONS MANAGEMENT (LOCALSTORAGE) ---
    function restoreLayout() {
        const savedPositions = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        const tables = document.querySelectorAll('.table-wrapper');
        
        // Config Grid
        const cols = 2; 
        const spacingX = 350; 
        const spacingY = 350;
        let startX = 50;
        let startY = 100;

        // Helper: Cek apakah koordinat (x,y) bertabrakan dengan meja yang sudah ada
        const isOccupied = (x, y) => {
            for (let pid in savedPositions) {
                const pos = savedPositions[pid];
                // Simple collision check (anggap ukuran meja rata-rata 300x300)
                if (Math.abs(pos.x - x) < 200 && Math.abs(pos.y - y) < 200) {
                    return true;
                }
            }
            return false;
        };

        tables.forEach((table) => {
            const id = table.id.replace('table-wrapper-', '');
            
            if (savedPositions[id]) {
                table.style.left = savedPositions[id].x + 'px';
                table.style.top = savedPositions[id].y + 'px';
            } else {
                // Cari slot kosong terdekat dari pojok kiri atas
                let found = false;
                let i = 0;
                let x, y;

                while (!found) {
                    let col = i % cols;
                    let row = Math.floor(i / cols);
                    
                    x = startX + (col * spacingX);
                    y = startY + (row * spacingY);

                    if (!isOccupied(x, y)) {
                        found = true;
                    }
                    i++;
                    if(i > 500) found = true; // Safety break
                }
                
                table.style.left = x + 'px';
                table.style.top = y + 'px';
                
                // Update local variable agar meja baru berikutnya di loop ini tidak menumpuk
                savedPositions[id] = { x, y };
                savePosition(id, x, y);
            }
        });
    }

    function savePosition(id, x, y) {
        const savedPositions = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        savedPositions[id] = { x: parseInt(x), y: parseInt(y) };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(savedPositions));
    }

    function removePosition(id) {
        const savedPositions = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        if (savedPositions[id]) {
            delete savedPositions[id];
            localStorage.setItem(STORAGE_KEY, JSON.stringify(savedPositions));
        }
    }


    // --- FULLSCREEN LOGIC ---
    function enterFullscreenMode() {
        const elem = document.getElementById("floorplanContainer");
        if (elem.requestFullscreen) elem.requestFullscreen();
        else if (elem.webkitRequestFullscreen) elem.webkitRequestFullscreen();
        else if (elem.msRequestFullscreen) elem.msRequestFullscreen();
        
        document.getElementById('floorplanPlaceholder').classList.add('hidden');
        document.getElementById('floorplanContent').classList.remove('hidden');
        document.getElementById('floorplanContent').classList.add('flex');
    }

    function exitFullscreenMode() {
        if (document.exitFullscreen) document.exitFullscreen();
        else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
        else if (document.msExitFullscreen) document.msExitFullscreen();
    }

    document.addEventListener("fullscreenchange", onFullscreenChange);
    document.addEventListener("webkitfullscreenchange", onFullscreenChange);
    document.addEventListener("mozfullscreenchange", onFullscreenChange);
    document.addEventListener("msfullscreenchange", onFullscreenChange);

    function onFullscreenChange() {
        const isFullscreen = document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;
        if (!isFullscreen) {
            document.getElementById('floorplanPlaceholder').classList.remove('hidden');
            document.getElementById('floorplanContent').classList.add('hidden');
            document.getElementById('floorplanContent').classList.remove('flex');
            if(isLayoutMode) toggleLayoutMode();
        }
    }

    // --- CRUD OPERATIONS ---
    function submitTableForm() {
        const id = document.getElementById('editTableId').value;
        const name = document.getElementById('tableName').value;
        const type = document.getElementById('tableType').value;
        const capacity = document.getElementById('tableCapacity').value;
        
        if(!name || !capacity) { alert('Data tidak lengkap'); return; }

        const btn = document.querySelector('#tableForm button[onclick="submitTableForm()"]');
        const originalText = btn.innerText;
        btn.innerText = 'Menyimpan...'; btn.disabled = true;

        let url = "{{ route('floorplan.store') }}";
        let method = 'POST';
        if (id) {
            url = "{{ url('floor-plan/update') }}/" + id;
            method = 'PUT';
        }
        
        fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify({ name, type, capacity })
        })
        .then(r => r.json())
        .then(res => {
            if(res.success) {
                localStorage.setItem('floorplanActionMessage', res.message);
                window.location.reload();
            } else {
                alert('Gagal: ' + res.message);
                btn.innerText = originalText; btn.disabled = false;
            }
        })
        .catch(err => { console.error(err); alert('Error sistem'); btn.innerText = originalText; btn.disabled = false; });
    }

    function deleteTable(id) {
        if(!confirm('Hapus meja ini?')) return;
        
        const url = "{{ url('floor-plan/delete') }}/" + id;
        fetch(url, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        })
        .then(r => r.json())
        .then(res => {
            if(res.success) {
                // Hapus juga dari localStorage agar bersih
                removePosition(id);
                localStorage.setItem('floorplanActionMessage', res.message);
                window.location.reload();
            } else {
                alert('Gagal menghapus');
            }
        });
    }

    // --- Helper Functions ---
    let selectedParticipantId = null;
    let isLayoutMode = false;

    function toggleLayoutMode() {
        isLayoutMode = !isLayoutMode;
        const btn = document.getElementById('btnLayoutMode');
        const handles = document.querySelectorAll('.move-handle');
        const visuals = document.querySelectorAll('.table-visual');
        const actions = document.querySelectorAll('.action-buttons');

        if(isLayoutMode) {
            btn.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
            btn.innerHTML = '<i data-lucide="check" class="w-3 h-3"></i> Selesai';
            handles.forEach(h => h.classList.remove('hidden'));
            visuals.forEach(v => v.classList.add('opacity-50', 'pointer-events-none'));
            actions.forEach(a => a.classList.remove('hidden', 'opacity-0')); 
            enableDragging();
        } else {
            btn.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
            btn.innerHTML = '<i data-lucide="move" class="w-3 h-3"></i> Atur Layout';
            handles.forEach(h => h.classList.add('hidden'));
            visuals.forEach(v => v.classList.remove('opacity-50', 'pointer-events-none'));
            actions.forEach(a => a.classList.add('opacity-0'));
        }
        lucide.createIcons();
    }
    
    function enableDragging() {
        const draggables = document.querySelectorAll('.table-wrapper');
        draggables.forEach(elm => {
            let startX, startY, initialLeft = 0, initialTop = 0;
            const handle = elm.querySelector('.move-handle');
            if(!handle) return; 

            handle.onmousedown = dragMouseDown;

            function dragMouseDown(e) {
                e.preventDefault();
                startX = e.clientX;
                startY = e.clientY;
                // Ambil posisi left/top saat ini (bukan transform lagi)
                initialLeft = elm.offsetLeft;
                initialTop = elm.offsetTop;
                
                document.onmouseup = closeDragElement;
                document.onmousemove = elementDrag;
            }

            function elementDrag(e) {
                e.preventDefault();
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;
                
                const newLeft = initialLeft + dx;
                const newTop = initialTop + dy;

                elm.style.left = newLeft + "px";
                elm.style.top = newTop + "px";
            }

            function closeDragElement() {
                document.onmouseup = null;
                document.onmousemove = null;
                
                // Simpan posisi terakhir ke LocalStorage
                const id = elm.id.replace('table-wrapper-', '');
                savePosition(id, elm.style.left.replace('px',''), elm.style.top.replace('px',''));
            }
        });
    }

    function openAddTableModal() {
        document.getElementById('formModalTitle').innerHTML = '<i data-lucide="plus-circle" class="w-5 h-5 text-blue-600"></i> Tambah Meja Baru';
        document.getElementById('editTableId').value = '';
        document.getElementById('tableName').value = '';
        document.getElementById('tableCapacity').value = 6;
        document.getElementById('tableFormModal').classList.remove('hidden');
        lucide.createIcons();
    }
    function openEditTableModal(id, name, capacity, type) {
        document.getElementById('formModalTitle').innerHTML = '<i data-lucide="edit" class="w-5 h-5 text-amber-500"></i> Edit Meja';
        document.getElementById('editTableId').value = id;
        document.getElementById('tableName').value = name;
        document.getElementById('tableCapacity').value = capacity;
        document.getElementById('tableType').value = type;
        document.getElementById('tableFormModal').classList.remove('hidden');
        lucide.createIcons();
    }
    function closeTableFormModal() { document.getElementById('tableFormModal').classList.add('hidden'); }
    
    // Assignment & Info Modals
    function openTableDetail(tableId, tableName, participants) {
        if(isLayoutMode) return;
        const modal = document.getElementById('tableDetailModal');
        const list = document.getElementById('tableParticipantsList');
        document.getElementById('detailModalTitle').innerText = tableName;
        list.innerHTML = ''; 
        if(participants.length > 0) {
            participants.forEach(p => {
                const item = `<div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-100"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-xs font-bold text-slate-500">${p.name.charAt(0)}</div><div><div class="font-bold text-sm text-slate-800">${p.name}</div><div class="text-[10px] text-slate-500">${p.category} • Kursi ${p.seat_number}</div></div></div><span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Terisi</span></div>`;
                list.innerHTML += item;
            });
        } else { list.innerHTML = '<div class="text-center py-8 text-slate-400 text-sm">Belum ada peserta di meja ini.</div>'; }
        modal.classList.remove('hidden'); setTimeout(() => { modal.classList.remove('opacity-0'); document.getElementById('tableDetailCard').classList.remove('scale-95'); document.getElementById('tableDetailCard').classList.add('scale-100'); }, 10);
        lucide.createIcons();
    }
    function closeTableDetail() { const modal = document.getElementById('tableDetailModal'); modal.classList.add('opacity-0'); document.getElementById('tableDetailCard').classList.remove('scale-100'); document.getElementById('tableDetailCard').classList.add('scale-95'); setTimeout(() => modal.classList.add('hidden'), 300); }

    function showOccupantInfo(name, email, category, tableName, seatNum) {
        const modal = document.getElementById('occupantModal');
        document.getElementById('detailInitial').innerText = name.substring(0, 1).toUpperCase();
        document.getElementById('detailName').innerText = name;
        document.getElementById('detailEmail').innerText = email;
        document.getElementById('detailCategory').innerText = category;
        document.getElementById('detailLocation').innerText = `${tableName} - Kursi ${seatNum}`;
        modal.classList.remove('hidden'); setTimeout(() => { modal.classList.remove('opacity-0'); document.getElementById('occupantCard').classList.remove('scale-95'); document.getElementById('occupantCard').classList.add('scale-100'); }, 10);
    }
    function closeOccupantModal() { const modal = document.getElementById('occupantModal'); modal.classList.add('opacity-0'); document.getElementById('occupantCard').classList.remove('scale-100'); document.getElementById('occupantCard').classList.add('scale-95'); setTimeout(() => { modal.classList.add('hidden'); }, 300); }

    function openSeatingModal(participantId, name, category) {
        selectedParticipantId = participantId;
        document.getElementById('modalParticipantName').innerText = name;
        document.getElementById('seatingModal').classList.remove('hidden');
        lucide.createIcons();
    }
    function closeModal() { document.getElementById('seatingModal').classList.add('hidden'); selectedParticipantId = null; }
    function selectSeat(element, tableId, seatNumber, status) {
        if (status === 'occupied') { alert('Kursi ini sudah terisi!'); return; }
        if (!selectedParticipantId) return;
        const originalContent = element.innerHTML;
        element.innerHTML = '<i data-lucide="loader" class="animate-spin w-4 h-4"></i>';
        element.classList.remove('bg-white', 'text-green-600'); element.classList.add('bg-blue-600', 'text-white', 'border-blue-600'); lucide.createIcons();
        fetch("{{ route('floorplan.assign') }}", { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: JSON.stringify({ participant_id: selectedParticipantId, table_id: tableId, seat_number: seatNumber }) })
        .then(r => r.json()).then(data => {
            if (data.success) {
                // Untuk assign seat, kita bisa reload juga agar konsisten
                localStorage.setItem('floorplanActionMessage', 'Peserta berhasil ditempatkan');
                window.location.reload(); 
            } else { alert('Gagal: ' + data.message); element.innerHTML = originalContent; }
        }).catch(e => { console.error(e); alert('Terjadi kesalahan.'); element.innerHTML = originalContent; });
    }
</script>
@endpush
@endsection