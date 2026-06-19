<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Casts untuk mengubah tipe data otomatis
    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    // Relasi: Peserta duduk di satu meja
    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}