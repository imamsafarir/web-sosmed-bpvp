<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Konten extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'rencana_tayang' => 'datetime',
        'hasil_editor' => 'array', // Supaya bisa upload banyak file hasil
    ];

    // Relasi: Konten ini milik Kegiatan apa?
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // Relasi: Siapa planner yang buat?
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
