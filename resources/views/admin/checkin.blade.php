@extends('layouts.admin')

@section('title', 'Counter Check-in (Scanner)')

@section('content')
<!-- Load SweetAlert2 & Hotkeys -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-5xl mx-auto py-8">

    <!-- Header Stats -->
    <div class="grid grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <h3 class="text-slate-500 text-sm font-bold uppercase tracking-wider">Total Tamu</h3>
                <p class="text-4xl font-black text-slate-800 mt-2">{{ $total }}</p>
            </div>
            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center text-slate-400">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="bg-green-50 p-6 rounded-2xl border border-green-200 shadow-sm flex items-center justify-between">
            <div>
                <h3 class="text-green-600 text-sm font-bold uppercase tracking-wider">Sudah Hadir</h3>
                <p class="text-4xl font-black text-green-700 mt-2" id="statCheckedIn">{{ $checkedIn }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                <i data-lucide="user-check" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- KOLOM KIRI: INPUT SCANNER (Fokus Utama) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- 1. KOTAK INPUT UTAMA (Scanner Area) -->
            <div class="bg-white rounded-2xl shadow-xl border-2 border-blue-500 overflow-hidden relative group">
                <div class="bg-blue-600 p-4 text-white text-center">
                    <h2 class="font-bold text-lg flex items-center justify-center gap-2">
                        <i data-lucide="scan-barcode" class="w-6 h-6"></i> Area Scan
                    </h2>
                    <p class="text-blue-100 text-xs mt-1">Pastikan kursor kedip di bawah sini</p>
                </div>
                
                <div class="p-8 bg-slate-50">
                    <!-- Input ini akan selalu di-fokuskan oleh JS -->
                    <div class="relative">
                        <input type="text" id="qrInput" autocomplete="off" autofocus
                            class="w-full text-center font-mono text-2xl font-bold text-slate-900 py-4 px-4 rounded-xl border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none uppercase transition-all placeholder:text-slate-300"
                            placeholder="SCAN DISINI...">
                        
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 animate-pulse pointer-events-none">
                            <i data-lucide="arrow-left" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <!-- Indikator Status Fokus -->
                    <div id="focusIndicator" class="mt-4 text-center text-xs font-bold text-green-600 flex items-center justify-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                        SIAP MENERIMA DATA
                    </div>
                </div>
            </div>

            <!-- 2. TOMBOL DARURAT (Kamera Laptop) -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
                <button onclick="toggleCamera()" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2">
                    <i data-lucide="camera" class="w-4 h-4"></i> 
                    <span id="btnCamText">Gunakan Kamera Laptop (Cadangan)</span>
                </button>
                
                <!-- Container Kamera (Hidden by default) -->
                <div id="cameraContainer" class="hidden mt-4 bg-black rounded-lg overflow-hidden relative">
                    <div id="reader" class="w-full" style="min-height: 200px;"></div>
                    <button onclick="stopCamera()" class="absolute top-2 right-2 bg-red-600 text-white p-1 rounded-full shadow-lg hover:bg-red-700">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: HASIL VALIDASI -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 h-full min-h-[500px] flex flex-col relative overflow-hidden">
                <!-- Background Decoration -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-full blur-3xl -z-0 translate-x-1/2 -translate-y-1/2"></div>
                
                <div class="p-4 border-b border-slate-100 bg-white/80 backdrop-blur z-10 flex justify-between items-center">
                    <h2 class="font-bold text-slate-800">Hasil Validasi Tiket</h2>
                    <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded">Real-time</span>
                </div>
                
                <!-- Area Result -->
                <div id="resultArea" class="flex-1 p-8 flex flex-col items-center justify-center text-center z-10">
                    <div class="text-slate-300">
                        <i data-lucide="qr-code" class="w-32 h-32 mx-auto mb-6 opacity-20"></i>
                        <h3 class="font-bold text-xl text-slate-400">Menunggu Scan...</h3>
                        <p class="text-slate-400 mt-2">Tembak QR Code pada tiket tamu menggunakan scanner.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Audio Feedback -->
<audio id="scanSoundSuccess" src="https://assets.mixkit.co/active_storage/sfx/2000/2000-preview.mp3"></audio>
<audio id="scanSoundError" src="https://assets.mixkit.co/active_storage/sfx/2003/2003-preview.mp3"></audio>

@push('scripts')
<!-- Library HTML5-QRCode (Hanya untuk backup kamera) -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    const qrInput = document.getElementById('qrInput');
    const resultArea = document.getElementById('resultArea');
    const statCounter = document.getElementById('statCheckedIn');
    const focusIndicator = document.getElementById('focusIndicator');
    
    // --- 1. LOGIKA UTAMA: SCANNER FISIK ---
    
    // Auto-Focus Logic: Memastikan kursor selalu di input
    // Kecuali user sedang klik tombol lain atau alert muncul
    setInterval(() => {
        if (!Swal.isVisible() && document.activeElement !== qrInput) {
            qrInput.focus();
        }
    }, 2000); 

    qrInput.addEventListener('focus', () => {
        focusIndicator.innerHTML = '<span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span> SIAP MENERIMA DATA';
        focusIndicator.classList.replace('text-red-500', 'text-green-600');
        qrInput.parentElement.classList.add('ring-4', 'ring-blue-500/20');
    });

    qrInput.addEventListener('blur', () => {
        focusIndicator.innerHTML = '<i data-lucide="alert-circle" class="w-4 h-4"></i> KLIK DISINI UNTUK SCAN';
        focusIndicator.classList.replace('text-green-600', 'text-red-500');
        qrInput.parentElement.classList.remove('ring-4', 'ring-blue-500/20');
        lucide.createIcons();
    });

    // [PENTING] Logika Auto Submit jika Scanner tidak mengirim "Enter"
    // Ini menangani scanner yang hanya mengetik karakter tapi tidak enter
    let typingTimer;
    const doneTypingInterval = 300; // Tunggu 300ms setelah input berhenti

    qrInput.addEventListener('input', function() {
        clearTimeout(typingTimer);
        // Reset timer, jika user berhenti mengetik (scan selesai), jalankan fungsi
        typingTimer = setTimeout(doneTyping, doneTypingInterval);
    });

    function doneTyping() {
        const code = qrInput.value.trim();
        // Validasi minimal panjang karakter agar tidak submit kosong/sampah
        if (code.length > 5) {
            processCheckin(code);
            qrInput.value = ''; 
        }
    }

    // Backup: Event Listener Enter (Tetap dibiarkan jika scanner sudah disetting Enter)
    qrInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault(); 
            clearTimeout(typingTimer); // Batalkan timer auto-submit agar tidak double
            doneTyping();
        }
    });

    // --- 2. LOGIKA PROSES KE SERVER (AJAX) ---
    function processCheckin(qrCode) {
        // Tampilkan Loading State Sederhana
        resultArea.innerHTML = `
            <div class="animate-pulse flex flex-col items-center">
                <div class="h-12 w-12 bg-blue-200 rounded-full mb-4"></div>
                <div class="h-4 w-48 bg-slate-200 rounded mb-2"></div>
                <div class="h-3 w-32 bg-slate-200 rounded"></div>
            </div>
        `;

        fetch("{{ route('checkin.process') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ qr_code: qrCode })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('scanSoundSuccess').play().catch(e=>{});
                showSuccess(data);
                statCounter.innerText = parseInt(statCounter.innerText.replace(/,/g,'')) + 1;
                
            } else if (data.status === 'warning') {
                document.getElementById('scanSoundError').play().catch(e=>{});
                showWarning(data);
            } else {
                document.getElementById('scanSoundError').play().catch(e=>{});
                showError(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            showError('Terjadi kesalahan koneksi server.');
        })
        .finally(() => {
            // Pastikan fokus kembali ke input setelah proses selesai
            setTimeout(() => qrInput.focus(), 100);
        });
    }

    // --- 3. TAMPILAN HASIL (UI) ---
    
    function showSuccess(data) {
        const p = data.participant;
        // Data kursi dinamis
        const seatInfo = data.seat_info || { table_name: '-', seat_number: '-' };

        resultArea.innerHTML = `
            <div class="animate-in zoom-in duration-300 w-full max-w-md mx-auto">
                <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border-4 border-green-50">
                    <i data-lucide="check" class="w-12 h-12"></i>
                </div>
                
                <h2 class="text-4xl font-black text-slate-800 mb-2 leading-tight tracking-tight">${p.name}</h2>
                <div class="inline-block px-6 py-2 rounded-full text-base font-bold bg-blue-600 text-white mb-8 shadow-lg shadow-blue-200 uppercase tracking-widest">${p.category}</div>
                
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex flex-col justify-center">
                        <p class="text-xs text-slate-400 uppercase tracking-widest font-bold mb-2">LOKASI MEJA</p>
                        <p class="text-xl font-black text-slate-800 leading-tight break-words">${seatInfo.table_name}</p>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 flex flex-col justify-center">
                        <p class="text-xs text-blue-400 uppercase tracking-widest font-bold mb-2">NOMOR KURSI</p>
                        <p class="text-5xl font-black text-blue-600">${seatInfo.seat_number}</p>
                    </div>
                </div>

                <div class="bg-green-50 text-green-700 py-4 rounded-xl font-bold border border-green-200 flex items-center justify-center gap-2">
                    <i data-lucide="user-check" class="w-5 h-5"></i> 
                    CHECK-IN BERHASIL
                </div>
            </div>
        `;
        lucide.createIcons();

        // Notifikasi Print ID Card
        Swal.fire({
            title: '<strong>' + p.name + '</strong>',
            html: '<span class="text-slate-500">Check-in Berhasil! Cetak ID Card?</span>',
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: '<i class="lucide-printer"></i> Ya, Cetak',
            cancelButtonText: 'Lanjut (Esc)',
            focusCancel: true, 
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#64748b',
            timer: 5000, 
            timerProgressBar: true
        }).then((result) => {
            if (result.isConfirmed) {
                let printUrl = "{{ url('/participants') }}/" + data.participant_id + "/id-card";
                window.open(printUrl, '_blank');
            }
            // Kembalikan fokus ke input setelah alert tutup
            qrInput.focus();
        });
    }

    function showWarning(data) {
        const p = data.participant;
        const seatInfo = data.seat_info || { table_name: '-', seat_number: '-' };

        resultArea.innerHTML = `
            <div class="animate-in shake duration-300 w-full max-w-md mx-auto">
                <div class="w-24 h-24 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border-4 border-amber-50">
                    <i data-lucide="alert-triangle" class="w-12 h-12"></i>
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-2">${p.name}</h2>
                <div class="inline-block px-4 py-1 rounded bg-amber-100 text-amber-700 font-bold text-sm mb-6 uppercase tracking-wide">
                    ⚠️ SUDAH CHECK-IN SEBELUMNYA
                </div>
                
                <div class="bg-slate-50 p-6 rounded-xl border border-slate-200 mb-6 opacity-75">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-slate-400">INFO KURSI</span>
                    </div>
                    <div class="text-xl font-bold text-slate-800">
                        ${seatInfo.table_name} <span class="text-slate-300 mx-2">|</span> Kursi ${seatInfo.seat_number}
                    </div>
                </div>

                <div class="text-xs text-slate-400">
                    Waktu Scan Pertama: ${data.message.split('pada: ')[1]}
                </div>
            </div>
        `;
        lucide.createIcons();
    }

    function showError(msg) {
        resultArea.innerHTML = `
            <div class="animate-in zoom-in duration-300">
                <div class="w-24 h-24 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="x" class="w-12 h-12"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800 mb-2">Gagal Validasi</h2>
                <p class="text-red-600 font-bold text-lg px-4">${msg}</p>
                <p class="text-slate-400 mt-4 text-sm">Coba scan ulang atau cari nama manual.</p>
            </div>
        `;
        lucide.createIcons();
    }

    // --- 4. LOGIKA KAMERA CADANGAN (Toggle) ---
    let html5QrcodeScanner = null;
    function toggleCamera() {
        const container = document.getElementById('cameraContainer');
        const btnText = document.getElementById('btnCamText');
        
        if (container.classList.contains('hidden')) {
            container.classList.remove('hidden');
            btnText.innerText = "Tutup Kamera";
            
            // Start Camera
            html5QrcodeScanner = new Html5Qrcode("reader");
            html5QrcodeScanner.start({ facingMode: "environment" }, { fps: 10, qrbox: 250 }, 
                (decodedText) => {
                    qrInput.value = decodedText;
                    processCheckin(decodedText);
                    stopCamera(); // Auto stop after scan
                });
        } else {
            stopCamera();
        }
    }

    function stopCamera() {
        if(html5QrcodeScanner) {
            html5QrcodeScanner.stop().then(() => html5QrcodeScanner.clear());
        }
        document.getElementById('cameraContainer').classList.add('hidden');
        document.getElementById('btnCamText').innerText = "Gunakan Kamera Laptop (Cadangan)";
    }

</script>
@endpush
@endsection