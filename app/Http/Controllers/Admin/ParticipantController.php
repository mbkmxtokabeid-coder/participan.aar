<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\Table;
use App\Models\EventSetting; // [BARU] Import Model EventSetting
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\EticketMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf; // [BARU] Import Facade PDF

class ParticipantController extends Controller
{
    /**
     * Menampilkan daftar peserta (List).
     */
    public function index(Request $request)
    {
        $query = Participant::query()->with('table'); 

        // 1. Fitur Pencarian (Nama & Email)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 2. Filter Kategori (VIP, VVIP, Regular)
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // 3. Filter Status Check-in (Hadir / Belum)
        if ($request->has('status') && $request->status != '') {
            $status = $request->status == 'hadir' ? true : false;
            $query->where('is_checked_in', $status);
        }

        $participants = $query->latest()->paginate(10); 

         $categories = Category::all();
        
        return view('admin.participants.index', compact('participants','categories'));
    }

    /**
     * Menampilkan form tambah peserta manual.
     */
    public function create()
    {
         $categories = Category::all();
        
        return view('admin.participants.create', compact('categories'));
        
    }

    /**
     * Menyimpan peserta baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email',
            'category' => 'required|exists:categories,name' 
        ]);

        $participant = Participant::create([
            'name' => $request->name,
            'email' => $request->email,
            'category' => $request->category,
            'qr_code_string' => (string) Str::uuid(),
            'is_checked_in' => false,
        ]);

        try {
            Mail::to($participant->email)->send(new EticketMail($participant));
        } catch (\Exception $e) {
            Log::error("Email gagal dikirim ke {$participant->email}: " . $e->getMessage());
        }

        return redirect()->route('participants.index')
                         ->with('success', 'Peserta berhasil ditambahkan & Email dikirim.');
    }

    /**
     * Menampilkan form edit peserta.
     */
    public function edit(Participant $participant)
    {
        // Ambil data semua meja untuk dropdown pilihan
        $tables = Table::orderBy('name')->get();
       // [BARU] Ambil data kategori dari database
        $categories = Category::all();
        
        return view('admin.participants.edit', compact('participant', 'tables', 'categories'));
    }

    /**
     * Update data peserta.
     */
    public function update(Request $request, Participant $participant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email,'.$participant->id,
            // [UPDATE] Validasi kategori dinamis
            'category' => 'required|exists:categories,name',
            'is_checked_in' => 'required|boolean',
            'table_id' => 'nullable|exists:tables,id', 
            'seat_number' => 'nullable|integer'         
        ]);

        $tableId = $request->table_id;
        $seatNumber = $request->seat_number;

        // Reset kursi jika meja dikosongkan
        if (empty($tableId)) {
            $seatNumber = null; 
        }

        $participant->update([
            'name' => $request->name,
            'email' => $request->email,
            'category' => $request->category,
            'is_checked_in' => $request->is_checked_in,
            'table_id' => $tableId,
            'seat_number' => $seatNumber
        ]);

        return redirect()->route('participants.index')
                         ->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Hapus peserta.
     */
    public function destroy(Participant $participant)
    {
        $participant->delete();
        return redirect()->route('participants.index')
                         ->with('success', 'Peserta dihapus.');
    }

    /**
     * [BARU] Generate PDF ID Card Peserta
     */
    public function printIdCard($id)
    {
        $participant = Participant::with('table')->findOrFail($id);
        $event = EventSetting::first(); // Ambil data event untuk logo, nama acara, dll

        // Ukuran kertas custom (dalam point). 
        // A6 (Name Tag Standar): 105mm x 148mm ≈ 297.64 x 419.53 point
        $customPaper = [0, 0, 297.64, 419.53]; 

        $pdf = Pdf::loadView('admin.participants.pdf_idcard', compact('participant', 'event'))
            ->setPaper($customPaper, 'portrait')
            ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->stream('ID-Card-'.$participant->name.'.pdf');
    }
}