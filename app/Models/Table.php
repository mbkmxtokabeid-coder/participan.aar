<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Satu meja punya banyak peserta
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}