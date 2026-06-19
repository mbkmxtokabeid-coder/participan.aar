<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Participant;
use Carbon\Carbon;

class CheckinController extends Controller
{
    // Menampilkan halaman Scan
    public function index()
    {
        // Hitung statistik real-time
        $total = Participant::count();
        $checkedIn = Participant::where('is_checked_in', true)->count();
        
        return view('admin.checkin', compact('total', 'checkedIn'));
    }

    // Memproses QR Code (AJAX)
    public function process(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string'
        ]);

        // Cari peserta berdasarkan QR Code
        $participant = Participant::where('qr_code_string', $request->qr_code)
                                  ->with('table') // Load data meja
                                  ->first();

        if (!$participant) {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code Tidak Ditemukan!'
            ], 404); // Status 404 agar ditangkap error block
        }

        // Siapkan data lokasi duduk untuk respon
        $tableName = $participant->table ? $participant->table->name : 'Belum ditentukan';
        $seatNumber = $participant->seat_number ? 'Kursi ' . $participant->seat_number : '';
        $locationString = $participant->table 
            ? $tableName . ' - ' . $seatNumber 
            : 'Waiting List (Arahkan ke Lounge)';

        // Cek jika sudah check-in
        if ($participant->is_checked_in) {
            return response()->json([
                'status' => 'warning',
                'participant' => $participant,
                'table' => $locationString,
                // Kirim data terpisah agar frontend bisa menampilkan nomor kursi lebih besar/jelas
                'seat_info' => [
                    'table_name' => $tableName,
                    'seat_number' => $participant->seat_number ?? '-',
                ],
                'message' => 'Peserta SUDAH Check-in sebelumnya pada: ' . Carbon::parse($participant->check_in_time)->format('H:i')
            ]);
        }

        // Proses Check-in
        $participant->update([
            'is_checked_in' => true,
            'checked_in_at' => now(), // <--- PERBAIKAN: Masukkan waktu saat ini
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'participant' => $participant,
            // [PENTING] ID Peserta wajib dikirim agar tombol cetak ID Card berfungsi
            'participant_id' => $participant->id,
            'table' => $locationString,
            // Kirim data terpisah untuk fleksibilitas tampilan
            'seat_info' => [
                'table_name' => $tableName,
                'seat_number' => $participant->seat_number ?? '-',
            ],
            'message' => 'Check-in Berhasil!'
        ]);
    }
}