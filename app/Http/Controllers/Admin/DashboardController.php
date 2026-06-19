<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\Category;
use App\Models\Table;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama admin dengan statistik.
     */
    public function index()
    {
        // 1. Ambil Statistik Utama
        $totalParticipants = Participant::count();
        $checkedInCount = Participant::where('is_checked_in', true)->count();
        $seatedCount = Participant::whereNotNull('table_id')->count();

        // 2. Ambil Data Kapasitas (Total Kursi vs Kursi Terisi)
        // Menghitung persentase okupansi ruangan
        $totalSeats = Table::sum('capacity');
        $occupiedSeats = Participant::whereNotNull('table_id')->count();

        // 3. Ambil 5 Peserta Terbaru (untuk tabel "Registrasi Terbaru")
        // Diurutkan dari yang paling baru mendaftar
        $recentParticipants = Participant::latest()
                                ->take(5)
                                ->get();
        $categories = Category::all();
        // 4. Kirim semua data ke View 'admin.dashboard'
        return view('admin.dashboard', compact(
            'totalParticipants',
            'checkedInCount',
            'seatedCount',
            'totalSeats',
            'occupiedSeats',
            'categories',
            'recentParticipants'
        ));
    }
}