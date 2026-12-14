<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /** Shared with AdminController — keep both in sync. */
    private const IMAGE_DIR = 'avatar';

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /* ---------- Avatar accessor ---------- */

    /**
     * Public URL for the user avatar, or a placeholder.
     *
     * Files live in storage/app/public/avatar/<basename> and are served
     * via /storage/avatar/<basename> (requires `php artisan storage:link`).
     */
    public function getAvatarUrlAttribute(): string
    {
        $placeholder = asset('assets/img/no-image-found.png');

        if (empty($this->avatar)) {
            return $placeholder;
        }

        $filename = basename($this->avatar);
        $path     = self::IMAGE_DIR . '/' . $filename;

        if (!Storage::disk('public')->exists($path)) {
            return $placeholder;
        }

        return asset('storage/' . $path);
    }

    /**
     * Alias kept for any view/code still reading $user->image_url or
     * $user->flag_url.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->avatar_url;
    }

    public function getFlagUrlAttribute(): string
    {
        return $this->avatar_url;
    }

    /* ---------- File cleanup ---------- */

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            if (empty($user->avatar)) {
                return;
            }

            $path = self::IMAGE_DIR . '/' . basename($user->avatar);

            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        });
    }
}