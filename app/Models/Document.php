<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'file_path',
        'unique_hash',
        'description',
    ];

    /**
     * Document belongs to User (uploader)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Document belongs to Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Document has many DownloadLogs
     */
    public function downloadLogs()
    {
        return $this->hasMany(DownloadLog::class);
    }

    /**
     * Document belongs to many Users (yang mendownload) melalui download_logs
     */
    public function downloaders()
    {
        return $this->belongsToMany(User::class, 'download_logs')
                    ->withPivot('ip_address', 'user_agent', 'downloaded_at');
    }
}
