<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\EventSetting; // [PENTING] Import Model Setting
use App\Models\Category;
use App\Mail\EticketMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PublicController extends Controller
{
    /**
     * Menampilkan Halaman Landing Page.
     * Mengirimkan data event (nama, lokasi, tgl, dll) ke view.
     */
    public function index()
    {
        // Ambil pengaturan event pertama dari database
        $event = EventSetting::first();
        $categories = Category::all();
        // Kirim variabel $event ke view 'welcome'
        return view('welcome', compact('event', 'categories'));
    }

    /**
     * Menyimpan data pendaftaran tamu dari form Landing Page.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email', 
            'category' => 'required|exists:categories,name' 
        ], [
            'email.unique' => 'Email ini sudah terdaftar sebelumnya.',
            'required' => 'Kolom ini wajib diisi.'
        ]);

        // 2. Simpan ke Database
        $participant = Participant::create([
            'name' => $request->name,
            'email' => $request->email,
            'category' => $request->category,
            'qr_code_string' => (string) Str::uuid(), 
            'is_checked_in' => false,
        ]);

        // 3. Kirim Email E-Tiket 
        try {
            Mail::to($participant->email)->send(new EticketMail($participant));
        } catch (\Exception $e) {
            // Log error jika email gagal, tapi jangan hentikan proses registrasi
            Log::error("Gagal mengirim email ke {$participant->email}: " . $e->getMessage());
        }

        // 4. Kembali dengan pesan sukses
        return back()
            ->with('success', true)
            ->with('name', $request->name);
    }

    /**
     * [UPDATE] Menampilkan E-Ticket di browser (HTML View).
     * Sekarang mengirimkan data event dari database.
     */
    public function showTicket($qr_code)
    {
        $participant = Participant::where('qr_code_string', $qr_code)
                                    ->with('table') 
                                    ->firstOrFail();
        
        // Ambil data event terbaru
        $event = EventSetting::first();

        return view('emails.eticket', compact('participant', 'event'));
    }

    /**
     * [UPDATE] Fitur Download PDF Manual.
     * Sekarang mengirimkan data event dari database agar PDF dinamis.
     */
    public function downloadTicketPdf($qr_code)
    {
        $participant = Participant::where('qr_code_string', $qr_code)
                                    ->with('table') 
                                    ->firstOrFail();

        // Ambil data event terbaru
        $event = EventSetting::first();

        // Load view yang sama, tapi render sebagai PDF dengan data event
        $pdf = Pdf::loadView('emails.eticket', compact('participant', 'event'))
                  ->setPaper('a4', 'portrait')
                  // Tambahkan opsi remote enabled untuk gambar QR/Logo dari URL luar
                  ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);
        
        return $pdf->download('E-Ticket-'.$participant->name.'.pdf');
    }
}