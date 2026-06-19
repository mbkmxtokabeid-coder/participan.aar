<?php

namespace App\Mail;

use App\Models\Participant;
use App\Models\EventSetting; // [PENTING] Import Model EventSetting
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class EticketMail extends Mailable
{
    use Queueable, SerializesModels;

    public $participant;
    public $event; // [BARU] Properti public untuk menyimpan data event

    public function __construct(Participant $participant)
    {
        $this->participant = $participant;
        // [BARU] Ambil data event agar tersedia di email view
        $this->event = EventSetting::first(); 
    }

    public function envelope(): Envelope
    {
        // [UPDATE] Judul Email Dinamis sesuai Nama Event
        $eventName = $this->event->event_name ?? 'Event Invitation';
        
        return new Envelope(
            subject: 'E-Ticket & Akses Masuk: ' . $eventName,
        );
    }

    public function content(): Content
    {
        // Karena $event adalah properti public, Laravel otomatis mengirimnya ke view
        return new Content(
            view: 'emails.eticket',
        );
    }

    /**
     * Lampirkan file PDF E-Ticket.
     */
    public function attachments(): array
    {
        // 1. Generate PDF
        // [PENTING] Kita WAJIB kirim 'event' secara manual ke sini karena Pdf::loadView berjalan terpisah
        $pdf = Pdf::loadView('emails.eticket', [
            'participant' => $this->participant,
            'event' => $this->event
        ])->setPaper('a4', 'portrait')
          ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]); // Agar gambar QR/Logo muncul

        // 2. Kembalikan sebagai lampiran
        return [
            Attachment::fromData(fn () => $pdf->output(), 'E-Ticket-'.$this->participant->name.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}