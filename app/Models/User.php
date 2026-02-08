<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string|null $username
 * @property string $email
 * @property string $password
 * @property string $role
 * @property string|null $profile_photo
 * @property string|null $jabatan
 * @property string|null $golongan
 * @property string|null $tempat_lahir
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class User extends Authenticatable 
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'profile_photo',
        'jabatan',
        'golongan',
        'tempat_lahir',
        'tanggal_lahir',
    ];

    /**
     * Get profile photo URL or default avatar
     */
    public function getProfilePhotoUrl(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        
        // Return default avatar with user initials
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366f1&color=fff';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Check if user is Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is Guru
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Check if user is regular User
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * User has many Documents (yang diupload)
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * User has many DownloadLogs
     */
    public function downloadLogs()
    {
        return $this->hasMany(DownloadLog::class);
    }

    /**
     * User belongs to many Documents (yang didownload) melalui download_logs
     */
    public function downloadedDocuments()
    {
        return $this->belongsToMany(Document::class, 'download_logs')
                    ->withPivot('ip_address', 'user_agent', 'downloaded_at');
    }

    /**
     * User has many CareerHistories (riwayat jabatan)
     */
    public function careerHistories()
    {
        return $this->hasMany(CareerHistory::class)->orderBy('tanggal_mulai', 'desc');
    }

    /**
     * User has many Posts (author)
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Get current/latest career
     */
    public function currentCareer()
    {
        return $this->careerHistories()->whereNull('tanggal_selesai')->first();
    }

    /**
     * Get formatted tempat tanggal lahir
     */
    public function getTempatTanggalLahirAttribute(): string
    {
        if ($this->tempat_lahir && $this->tanggal_lahir) {
            return $this->tempat_lahir . ', ' . $this->tanggal_lahir->format('d F Y');
        }
        return '-';
    }
}
