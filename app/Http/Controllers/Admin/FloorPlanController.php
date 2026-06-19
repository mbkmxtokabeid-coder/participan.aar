<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\Table;
use Illuminate\Http\Request;

class FloorPlanController extends Controller
{
    /**
     * Menampilkan halaman visual seating arrangement.
     */
    public function index()
    {
        $tables = Table::with('participants')->get();
        
        $unseatedParticipants = Participant::whereNull('table_id')
                                    ->orderBy('category', 'desc')
                                    ->orderBy('name', 'asc')
                                    ->get();

        return view('admin.floorplan', compact('tables', 'unseatedParticipants'));
    }

    /**
     * Menyimpan meja baru (Method Baru).
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:rect,round,classroom',
            'capacity' => 'required|integer|min:1|max:20', // Batasi max 20 agar UI tidak rusak
        ]);

        // 2. Simpan ke Database
        Table::create([
            'name' => $request->name,
            'type' => $request->type,
            'capacity' => $request->capacity,
        ]);

        // 3. Response JSON sukses
        return response()->json([
            'success' => true, 
            'message' => 'Meja berhasil ditambahkan.'
        ]);
    }

    /**
     * Mengupdate data meja (Edit).
     * Sesuai dengan route: Route::put('/floor-plan/update/{id}', ...)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:rect,round,classroom',
            'capacity' => 'required|integer|min:1|max:20',
        ]);

        $table = Table::findOrFail($id);
        
        // LOGIKA KHUSUS: 
        // Jika kapasitas dikurangi (misal dari 6 jadi 4), 
        // maka peserta yang duduk di kursi > 4 harus 'diusir' ke waiting list.
        if ($request->capacity < $table->capacity) {
            Participant::where('table_id', $table->id)
                       ->where('seat_number', '>', $request->capacity)
                       ->update(['table_id' => null, 'seat_number' => null]);
        }

        $table->update([
            'name' => $request->name,
            'type' => $request->type,
            'capacity' => $request->capacity,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Meja berhasil diperbarui.'
        ]);
    }

    /**
     * Menghapus meja (Delete).
     * Sesuai dengan route: Route::delete('/floor-plan/delete/{id}', ...)
     */
    public function destroy($id)
    {
        $table = Table::findOrFail($id);
        
        // Jika di migration database Anda menggunakan ->nullOnDelete(), 
        // peserta otomatis jadi null table_id-nya.
        // Jika tidak, kita bisa paksa update manual di sini:
        // $table->participants()->update(['table_id' => null, 'seat_number' => null]);
        
        $table->delete();

        return response()->json([
            'success' => true, 
            'message' => 'Meja berhasil dihapus. Peserta dikembalikan ke waiting list.'
        ]);
    }

    /**
     * Menangani proses Assign Seat via AJAX.
     */
    public function assignSeat(Request $request)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'table_id'       => 'required|exists:tables,id',
            'seat_number'    => 'required|integer'
        ]);

        $participant = Participant::findOrFail($request->participant_id);

        // Cek okupansi kursi (swap jika perlu)
        $existingOccupant = Participant::where('table_id', $request->table_id)
                                       ->where('seat_number', $request->seat_number)
                                       ->where('id', '!=', $participant->id)
                                       ->first();

        if ($existingOccupant) {
            $existingOccupant->update(['table_id' => null, 'seat_number' => null]);
        }

        $participant->update([
            'table_id' => $request->table_id,
            'seat_number' => $request->seat_number
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Peserta berhasil ditempatkan.',
            'participant_name' => $participant->name
        ]);
    }
}