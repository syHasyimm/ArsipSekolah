<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadLog extends Model
{
    public $timestamps = false; // Tidak pakai created_at & updated_at

    protected $fillable = [
        'user_id',
        'document_id',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];

    protected $casts = [
        'downloaded_at' => 'datetime',
    ];

    /**
     * DownloadLog belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * DownloadLog belongs to Document
     */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
