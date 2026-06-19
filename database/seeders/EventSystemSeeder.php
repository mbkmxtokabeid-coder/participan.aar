<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;
use App\Models\Participant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class EventSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Bersihkan data lama (Opsional, agar tidak duplikat saat re-seed)
        // Kita matikan pengecekan foreign key sementara agar bisa truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Participant::truncate();
        Table::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Buat Data Meja (Tables)
        $vipTable = Table::create([
            'name' => 'Meja VIP 01',
            'type' => 'round', // Bulat
            'capacity' => 6
        ]);

        $regularTableA = Table::create([
            'name' => 'Meja Regular A',
            'type' => 'rect', // Persegi
            'capacity' => 10
        ]);

        $regularTableB = Table::create([
            'name' => 'Meja Regular B',
            'type' => 'rect',
            'capacity' => 10
        ]);

        // 3. Buat Peserta VVIP (Kasus: Sudah Check-in & Sudah Duduk)
        Participant::create([
            'name' => 'Budi Santoso (CEO)',
            'email' => 'ceo@eventflow.id',
            'category' => 'VVIP',
            'qr_code_string' => Str::uuid(),
            'is_checked_in' => true,
            'checked_in_at' => now()->subMinutes(45), // Datang 45 menit lalu
            'table_id' => $vipTable->id,
            'seat_number' => 1
        ]);

        // 4. Buat Peserta VIP (Kasus: Belum Check-in, tapi meja sudah di-booking)
        Participant::create([
            'name' => 'Siti Aminah (Direktur)',
            'email' => 'direktur@eventflow.id',
            'category' => 'VIP',
            'qr_code_string' => Str::uuid(),
            'is_checked_in' => false,
            'table_id' => $vipTable->id,
            'seat_number' => 2
        ]);

        // 5. Buat Peserta Regular (Kasus: Belum Datang & Belum Dapat Meja)
        // Kita loop untuk membuat banyak data sekaligus
        $staffNames = ['Andi', 'Bayu', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Indah', 'Joko'];
        
        foreach ($staffNames as $index => $name) {
            Participant::create([
                'name' => $name . ' Staff',
                'email' => strtolower($name) . '@corp.com',
                'category' => 'Regular',
                'qr_code_string' => Str::uuid(),
                'is_checked_in' => false,
                'table_id' => null, // Sengaja dikosongkan agar Admin bisa drag & drop nanti
                'seat_number' => null
            ]);
        }
        
        // 6. Buat Peserta Go-Show (Kasus: Check-in tapi belum punya meja)
        Participant::create([
            'name' => 'Tamu Dadakan',
            'email' => 'guest@vip.com',
            'category' => 'VIP',
            'qr_code_string' => Str::uuid(),
            'is_checked_in' => true,
            'checked_in_at' => now()->subMinutes(5),
            'table_id' => null,
            'seat_number' => null
        ]);
    }
}