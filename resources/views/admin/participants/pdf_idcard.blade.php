<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>ID Card - {{ $participant->name }}</title>
    <style>
        @page { margin: 0; }
        body { 
            font-family: 'Helvetica', sans-serif; 
            background-color: #fff; 
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .container {
            width: 100%;
            height: 100%;
            position: relative;
        }
        .header {
            background-color: #1e293b; /* Slate 800 */
            color: white;
            padding: 20px 10px;
            /* Border default (fallback), nanti di-override inline */
            border-bottom: 5px solid #e2e8f0; 
        }
        .logo {
            max-height: 50px;
            margin-bottom: 5px;
            object-fit: contain;
        }
        .event-name {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }
        .content {
            padding: 20px;
            padding-bottom: 80px; /* Memberi ruang agar tidak tertutup footer */
        }
        .participant-name {
            font-size: 26px; /* Diperbesar sedikit */
            font-weight: bold;
            color: #0f172a;
            margin-top: 20px;
            margin-bottom: 20px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        
        .qr-area {
            margin: 10px auto;
        }
        .qr-img {
            width: 120px; /* Diperbesar sedikit */
            height: 120px;
            padding: 5px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
        }
        .details {
            margin-top: 25px;
            font-size: 11px;
            color: #64748b;
            border-top: 1px dashed #cbd5e1;
            padding-top: 15px;
        }
        .detail-item {
            margin-bottom: 5px;
        }
        .seat-info {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 8px;
        }
        
        /* FOOTER BAR DESAIN BARU */
        .footer-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70px; /* Tinggi footer diperbesar */
            line-height: 50px; /* Agar teks vertikal center */
            text-align: center;
            width: 100%;
        }
        .footer-text {
            color: white;
            font-size: 28px; /* Teks Besar */
            font-weight: 900; /* Extra Bold */
            text-transform: uppercase;
            letter-spacing: 3px;
            font-family: sans-serif;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    @php
        // 1. Ambil data kategori dari DB berdasarkan nama
        $catRecord = \App\Models\Category::where('name', $participant->category)->first();
        $catColor = $catRecord ? $catRecord->color : 'gray';

        // 2. Mapping warna ke Hex
        $hexMap = [
            'gray'   => '#64748b', // Slate 500
            'blue'   => '#3b82f6', // Blue 500
            'purple' => '#9333ea', // Purple 600 (Lebih vibrant)
            'red'    => '#dc2626', // Red 600
            'green'  => '#16a34a', // Green 600
            'yellow' => '#ca8a04', // Yellow 600 (Agar tulisan putih terbaca)
            'pink'   => '#db2777', // Pink 600
            'indigo' => '#4f46e5', // Indigo 600
        ];
        $bgHex = $hexMap[$catColor] ?? '#64748b';
    @endphp

    <div class="container">
        <!-- Header: Logo & Nama Event -->
        <!-- [UPDATE] Border bottom mengikuti warna kategori -->
        <div class="header" style="border-bottom: 5px solid {{ $bgHex }};">
            @if(isset($event->kv_image) && $event->kv_image)
                <img src="{{ public_path('storage/' . $event->kv_image) }}" class="logo">
            @endif
            <div class="event-name">{{ $event->event_name ?? 'EVENT NAME' }}</div>
        </div>

        <!-- Content Utama -->
        <div class="content">
            <!-- Nama Peserta -->
            <div class="participant-name">{{ $participant->name }}</div>
            
            <!-- QR Code -->
            <div class="qr-area">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $participant->qr_code_string }}" class="qr-img">
            </div>

            <!-- Lokasi & Detail -->
            <div class="details">
                <div class="detail-item">
                    <strong>TANGGAL:</strong> {{ isset($event->event_date) ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') : '-' }}
                </div>
                <div class="detail-item">
                    <strong>LOKASI:</strong> {{ $event->event_location ?? '-' }}
                </div>
                
                @if($participant->table)
                    <div class="seat-info">
                        SEAT: {{ $participant->table->name }} - No. {{ $participant->seat_number }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer Bar dengan Warna & Teks Kategori Besar -->
        <div class="footer-bar" style="background-color: {{ $bgHex }};">
            <span class="footer-text">{{ $participant->category }}</span>
        </div>
    </div>
</body>
</html>