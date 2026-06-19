@extends('layouts.admin')

@section('header_title', 'Edit Peserta')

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
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
            <h2 class="text-lg font-bold text-slate-800">Perbarui Data Peserta</h2>
            <!-- Badge Kategori Saat Ini (Dinamis Warna) -->
            @php
                // Mencari data kategori berdasarkan nama yang tersimpan di participant
                $currentCat = $categories->firstWhere('name', $participant->category);
                $color = $currentCat ? $currentCat->color : 'gray';
                $c = $color == 'gray' ? 'slate' : $color;
            @endphp
            <span class="px-2.5 py-1 rounded-full text-xs font-bold border bg-{{ $c }}-100 text-{{ $c }}-700 border-{{ $c }}-200">
                {{ $participant->category }}
            </span>
        </div>

        <form action="{{ route('participants.update', $participant->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $participant->name) }}" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $participant->email) }}" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kategori (Standard Select Dropdown) -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kategori Undangan</label>
                    <div class="relative">
                        <select name="category" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white text-slate-700 appearance-none cursor-pointer">
                            <option value="" disabled>Pilih Kategori</option>
                            
                            <!-- Looping Data Kategori dari Database -->
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}" {{ old('category', $participant->category) == $cat->name ? 'selected' : '' }}>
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

                <!-- Status Check-in -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status Kehadiran</label>
                    <select name="is_checked_in" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white cursor-pointer">
                        <option value="0" {{ old('is_checked_in', $participant->is_checked_in) == 0 ? 'selected' : '' }}>Belum Hadir</option>
                        <option value="1" {{ old('is_checked_in', $participant->is_checked_in) == 1 ? 'selected' : '' }}>Sudah Hadir</option>
                    </select>
                    @error('is_checked_in') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Bagian Posisi Duduk (Meja & Kursi) -->
            <div class="border-t border-slate-100 pt-6 mt-6">
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="armchair" class="w-5 h-5 text-slate-400"></i>
                    <h3 class="text-sm font-bold text-slate-800">Posisi Duduk</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Pilih Meja -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Pilih Meja</label>
                        <select name="table_id" id="table_select" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white cursor-pointer">
                            <option value="">-- Belum Ada Meja (Waiting List) --</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}" {{ old('table_id', $participant->table_id) == $table->id ? 'selected' : '' }}>
                                    {{ $table->name }} ({{ $table->category }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1">Pilih "Belum Ada Meja" untuk menghapus penempatan kursi.</p>
                        @error('table_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nomor Kursi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nomor Kursi</label>
                        <select name="seat_number" id="seat_select" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white disabled:bg-slate-100 disabled:text-slate-400">
                            <option value="">-- Pilih Meja Dulu --</option>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1">Hanya menampilkan kursi yang kosong.</p>
                        @error('seat_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-6 flex justify-end gap-3 border-t border-slate-100 mt-6">
                <a href="{{ route('participants.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-600 font-bold hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-600/20 flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tableSelect = document.getElementById('table_select');
        const seatSelect = document.getElementById('seat_select');
        
        const currentTableId = "{{ $participant->table_id }}";
        const currentSeat = "{{ $participant->seat_number }}";

        const tablesData = {
            @foreach($tables as $table)
                "{{ $table->id }}": {
                    taken: @json($table->participants->pluck('seat_number')),
                    capacity: {{ $table->capacity ?? 0 }} 
                },
            @endforeach
        };

        function populateSeats(tableId) {
            seatSelect.innerHTML = '<option value="">-- Pilih Kursi --</option>';
            
            if (!tableId) {
                seatSelect.disabled = true;
                return;
            }

            seatSelect.disabled = false;
            
            const tableInfo = tablesData[tableId];
            
            // [FIX] Convert setiap elemen 'taken' menjadi Number agar .includes() bekerja akurat
            const takenSeats = tableInfo ? tableInfo.taken.map(Number) : [];
            const maxSeats = tableInfo ? tableInfo.capacity : 0; 
            
            if (maxSeats === 0) {
                 const option = document.createElement('option');
                 option.textContent = "Kapasitas Meja = 0 / Kosong";
                 option.disabled = true;
                 seatSelect.appendChild(option);
                 return;
            }

            let availableCount = 0;

            for (let i = 1; i <= maxSeats; i++) {
                // i adalah Number. takenSeats sekarang berisi Number. includes() akan bekerja benar.
                let isTaken = takenSeats.includes(i);
                
                // Jika kursi ini adalah milik peserta yang sedang diedit, anggap tidak 'taken' agar bisa dipilih ulang
                if (tableId == currentTableId && i == currentSeat) {
                    isTaken = false;
                }

                if (!isTaken) {
                    const option = document.createElement('option');
                    option.value = i;
                    option.textContent = `Kursi ${i}`;
                    
                    // Gunakan == (loose equality) untuk membandingkan i (int) dengan currentSeat (string dari blade)
                    if (tableId == currentTableId && i == currentSeat) {
                        option.selected = true;
                    }
                    
                    seatSelect.appendChild(option);
                    availableCount++;
                }
            }
            
            if (availableCount === 0) {
                 const option = document.createElement('option');
                 option.textContent = "Penuh (Tidak ada kursi kosong)";
                 option.disabled = true;
                 seatSelect.appendChild(option);
            }
        }

        tableSelect.addEventListener('change', function() {
            populateSeats(this.value);
        });

        populateSeats(tableSelect.value);
    });
</script>
@endpush
@endsection