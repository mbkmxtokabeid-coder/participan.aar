<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat Tabel Meja (Tables) terlebih dahulu
        // Kita buat duluan karena tabel Participants akan merujuk ke id tabel ini (Foreign Key)
        Schema::create('tables', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('name'); // Nama meja (misal: Meja VIP A)
            $table->string('type')->default('rect'); // Tipe meja: 'round' (bulat) atau 'rect' (persegi)
            $table->integer('capacity'); // Kapasitas maksimum kursi
            $table->timestamps(); // Created_at & Updated_at
        });

        // 2. Buat Tabel Peserta (Participants)
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Peserta
            $table->string('email')->unique(); // Email (harus unik)
            $table->string('category')->default('Regular'); // Kategori: Regular, VIP, VVIP
            $table->string('qr_code_string')->unique()->nullable(); // Kode unik untuk QR Scan
            
            // Status Kehadiran
            $table->boolean('is_checked_in')->default(false); // Default belum hadir
            $table->timestamp('checked_in_at')->nullable(); // Waktu check-in

            // Relasi ke Tabel Meja
            // nullable() -> Boleh kosong (karena saat daftar belum tentu langsung dapat meja)
            // constrained() -> Menyambungkan ke id di tabel 'tables'
            // nullOnDelete() -> Jika meja dihapus, data peserta tidak hilang (hanya table_id jadi null)
            $table->foreignId('table_id')->nullable()->constrained('tables')->nullOnDelete();
            
            $table->integer('seat_number')->nullable(); // Nomor kursi spesifik (misal: kursi ke-1)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Urutan drop dibalik: Hapus participants dulu, baru tables
        // Agar tidak error constraint violation
        Schema::dropIfExists('participants');
        Schema::dropIfExists('tables');
    }
};