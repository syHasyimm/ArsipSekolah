<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jabatan',
        'golongan',
        'unit_kerja',
        'tanggal_mulai',
        'tanggal_selesai',
        'sk_nomor',
        'sk_tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'sk_tanggal' => 'date',
    ];

    /**
     * Career history belongs to a user (guru)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if this career is currently active
     */
    public function isActive(): bool
    {
        return is_null($this->tanggal_selesai);
    }
}
