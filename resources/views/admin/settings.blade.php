@extends('layouts.admin')

@section('header_title', 'Pengaturan Event')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-8">
    
    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="border-b border-slate-100 pb-4 mb-4">
            <h3 class="text-lg font-bold text-slate-800">Informasi Umum</h3>
            <p class="text-sm text-slate-500">Informasi ini akan tampil di halaman depan (Landing Page).</p>
        </div>

        <!-- Nama Event -->
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Event</label>
            <input type="text" name="event_name" value="{{ old('event_name', $setting->event_name) }}" 
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Contoh: Corporate Gala Dinner 2024">
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi / Tagline</label>
            <textarea name="event_description" rows="3" 
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Deskripsi singkat acara...">{{ old('event_description', $setting->event_description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Lokasi -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Lokasi (Venue)</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="map-pin" class="w-4 h-4"></i></span>
                    <input type="text" name="event_location" value="{{ old('event_location', $setting->event_location) }}" 
                        class="w-full border border-slate-300 rounded-lg pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Acara</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><i data-lucide="calendar" class="w-4 h-4"></i></span>
                    <input type="date" name="event_date" value="{{ old('event_date', $setting->event_date) }}" 
                        class="w-full border border-slate-300 rounded-lg pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-6 mt-6">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Visualisasi</h3>
            <p class="text-sm text-slate-500 mb-4">Gambar ini akan menjadi key visual di halaman registrasi.</p>
            
            <!-- Key Visual / Gambar dengan PREVIEW -->
            <div class="flex flex-col md:flex-row gap-6 items-start">
                
                <!-- Kolom Input -->
                <div class="flex-1 w-full">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Upload Key Visual (KV)</label>
                    
                    <!-- Tambahkan class conditional untuk border merah jika error -->
                    <input type="file" name="kv_image" id="kvInput" accept="image/*" onchange="previewImage(event)"
                        class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border @error('kv_image') border-red-500 bg-red-50 text-red-500 @else border-slate-300 bg-slate-50 @enderror rounded-lg transition">
                    
                    <p class="text-xs text-slate-400 mt-2">Format: JPG, PNG. Max: 2MB.</p>

                    <!-- [MODIFIKASI] Menampilkan Pesan Error Validasi Gambar -->
                    @error('kv_image')
                        <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg flex items-start gap-3 animate-in slide-in-from-top-2">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                            <div class="text-sm text-red-600">
                                <span class="font-bold block">Gagal Upload Gambar:</span>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                </div>

                <!-- Kolom Preview -->
                <div class="w-full md:w-64">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Preview</label>
                    <div class="aspect-video w-full bg-slate-100 rounded-lg border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden relative group">
                        
                        <!-- Gambar Preview -->
                        <img id="kvPreview" 
                             src="{{ $setting->kv_image ? asset('storage/' . $setting->kv_image) : '' }}" 
                             alt="Preview" 
                             class="{{ $setting->kv_image ? '' : 'hidden' }} w-full h-full object-cover transition-transform group-hover:scale-105">
                        
                        <!-- Placeholder Icon -->
                        <div id="kvPlaceholder" class="{{ $setting->kv_image ? 'hidden' : 'flex' }} flex-col items-center justify-center text-slate-400">
                            <i data-lucide="image" class="w-8 h-8 mb-2"></i>
                            <span class="text-[10px] font-medium">No Image</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-100 flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition shadow-lg shadow-blue-600/20 flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('kvPreview');
        const placeholder = document.getElementById('kvPlaceholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                placeholder.classList.remove('flex');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection