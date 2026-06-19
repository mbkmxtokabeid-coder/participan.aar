<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_settings', function (Blueprint $table) {
            $table->id();
            $table->string('event_name')->default('Corporate Gala Dinner');
            $table->text('event_description')->nullable();
            $table->string('event_location')->default('Grand Ballroom Hotel Mulia');
            $table->date('event_date')->default(now());
            // Menyimpan path gambar background/logo (opsional)
            $table->string('kv_image')->nullable(); 
            $table->timestamps();
        });

        // Insert data default agar tidak error saat pertama kali load
        DB::table('event_settings')->insert([
            'event_name' => 'Corporate Gala Dinner 2024',
            'event_description' => 'Bergabunglah bersama kami di malam apresiasi. Silakan isi data diri Anda untuk mendapatkan E-Ticket dan nomor meja.',
            'event_location' => 'Grand Ballroom Hotel Mulia',
            'event_date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('event_settings');
    }
};