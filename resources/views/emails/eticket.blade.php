<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Ticket: {{ $participant->name }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; -webkit-print-color-adjust: exact; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; margin-top: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background-color: #1e293b; padding: 20px; text-align: center; color: white; }
        .content { padding: 30px; text-align: center; }
        .ticket-info { background-color: #f8fafc; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: left; border: 1px solid #e2e8f0; }
        .label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; font-weight: 600; }
        .value { font-size: 16px; font-weight: bold; color: #0f172a; margin-bottom: 15px; }
        .qr-code { margin: 20px auto; padding: 10px; border: 1px dashed #cbd5e1; display: inline-block; }
        .footer { background-color: #f1f5f9; padding: 15px; text-align: center; font-size: 12px; color: #64748b; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; }
        .bg-blue { background-color: #3b82f6; } 
        .bg-purple { background-color: #a855f7; } 
        .bg-gray { background-color: #64748b; } 
        
        .action-bar { text-align: center; margin-bottom: 20px; margin-top: 20px; }
        .btn-print { background-color: #0f172a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; border: 2px solid #0f172a; transition: all 0.3s; }
        .btn-download { background-color: white; color: #0f172a; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; border: 2px solid #0f172a; margin-left: 10px; }

        /* Style untuk Logo di Header */
        .event-logo { max-height: 80px; margin-bottom: 15px; object-fit: contain; }

        @media print {
            body { background-color: white; }
            .container { box-shadow: none; margin-top: 0; width: 100%; max-width: 100%; border: 1px solid #ddd; }
            .action-bar, .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    
    <!-- Tombol Aksi (Hanya muncul jika dibuka via browser) -->
    @if(request()->routeIs('ticket.show'))
    <div class="action-bar no-print">
        <a href="javascript:window.print()" class="btn-print">Cetak Tiket</a>
        <a href="{{ route('ticket.download', $participant->qr_code_string) }}" class="btn-download">Download PDF</a>
    </div>
    @endif

    <div class="container">
        <div class="header">
            <!-- Menampilkan Logo Event (KV) jika ada -->
            @if(isset($event->kv_image) && $event->kv_image)
                <!-- LOGIKA GAMBAR: 
                     - Jika di Browser (ticket.show) gunakan asset() agar bisa diload browser.
                     - Jika di PDF (Download/Email) gunakan public_path() agar DomPDF bisa baca file lokal server.
                -->
                <img src="{{ request()->routeIs('ticket.show') ? asset('storage/' . $event->kv_image) : public_path('storage/' . $event->kv_image) }}" 
                     alt="Event Logo" class="event-logo">
            @endif

            <!-- Nama Event Dinamis -->
            <h1 style="margin:0; font-size: 24px;">{{ $event->event_name ?? 'Corporate Gala Dinner' }}</h1>
            <p style="margin:5px 0 0 0; color: #94a3b8;">{{ $event->event_description ?? 'Official E-Ticket' }}</p>
        </div>
        
        <div class="content">
            <p>Halo, <strong>{{ $participant->name }}</strong>!</p>
            <p>Terima kasih telah melakukan registrasi. Berikut adalah E-Ticket Anda.</p>
            
            <div class="ticket-info">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 60%; vertical-align: top;">
                            <div class="label">Nama Peserta</div>
                            <div class="value">{{ $participant->name }}</div>
                            
                          <div class="label">Kategori</div>
                            <div class="value">
                                <!-- [UPDATE] Kategori & Warna Dinamis -->
                                @php
                                    // Ambil data kategori dari DB berdasarkan nama kategori peserta
                                    $catRecord = \App\Models\Category::where('name', $participant->category)->first();
                                    $catColor = $catRecord ? $catRecord->color : 'gray';

                                    // Mapping nama warna ke Hex code agar valid di PDF
                                    $hexMap = [
                                        'gray'   => '#64748b',
                                        'blue'   => '#3b82f6',
                                        'purple' => '#a855f7',
                                        'red'    => '#ef4444',
                                        'green'  => '#22c55e',
                                        'yellow' => '#eab308',
                                        'pink'   => '#ec4899',
                                        'indigo' => '#6366f1',
                                    ];
                                    $bgHex = $hexMap[$catColor] ?? '#64748b';
                                @endphp
                                
                                <span class="badge" style="background-color: {{ $bgHex }};">
                                    {{ $participant->category }}
                                </span>
                            </div>

                            <div class="label">Lokasi Duduk (Seat)</div>
                            <div class="value" style="color: #2563eb;">
                                @if($participant->table)
                                    {{ $participant->table->name }} - Kursi {{ $participant->seat_number }}
                                @else
                                    <span style="color: #94a3b8; font-style: italic; font-weight: normal; font-size: 14px;">
                                        Belum ditentukan (Diinformasikan saat check-in)
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td style="width: 40%; vertical-align: top; text-align: right;">
                            <div class="label" style="text-align: right;">Scan untuk Check-in</div>
                            <div class="qr-code">
                                <!-- QR Code via API -->
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $participant->qr_code_string }}" alt="QR Code" width="120" height="120">
                            </div>
                            <div style="font-size: 10px; color: #94a3b8; margin-top: 5px;">
                                #{{ substr($participant->qr_code_string, 0, 8) }}
                            </div>
                        </td>
                    </tr>
                </table>

                <div style="border-top: 1px dashed #e2e8f0; margin-top: 10px; padding-top: 15px;">
                    <div class="label">Waktu & Tempat</div>
                    <div class="value" style="font-size: 14px; font-weight: normal; margin-bottom: 0;">
                        <span style="color:#64748b; font-size:12px;">TANGGAL:</span><br>
                        <!-- Tanggal Dinamis -->
                        {{ isset($event->event_date) ? \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
                        <br><br>
                        
                        <span style="color:#64748b; font-size:12px;">LOKASI:</span><br>
                        <!-- Lokasi Dinamis -->
                        {{ $event->event_location ?? 'Grand Ballroom Hotel Mulia' }}
                    </div>
                </div>
            </div>

            <p style="font-size: 12px; color: #64748b; margin-top: 20px;">
                *Harap tunjukkan QR Code ini di meja registrasi.
                <br>
                @if(!request()->routeIs('ticket.show'))
                    <a href="{{ route('ticket.show', $participant->qr_code_string) }}" style="color: #3b82f6; text-decoration: none;" class="no-print">Lihat versi web terbaru</a>
                @endif
            </p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} {{ $event->event_name ?? 'Event Organizer' }}. All rights reserved.
        </div>
    </div>
</body>
</html>