<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Language extends Model
{
    use HasFactory;

    protected $table = 'languages';

    protected $fillable = [
        'flag',
        'name',
        'code',
        'status',
        'user_id',
        'updated_id',
    ];

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class, 'language_id', 'id');
    }

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'language_id', 'id');
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class, 'language_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_id');
    }

    /**
     * Public URL for the flag, or a placeholder.
     *
     * Files live flat in storage/app/public/flags/<basename> (see
     * LanguageController::IMAGE_DIR). Legacy DB values that include a
     * folder prefix (e.g. "uploads/lang/abc.png") are handled by keeping
     * only the basename and re-pointing at the current "flags/" folder.
     *
     * Uses asset() rather than Storage::url() so the URL resolves against
     * the current request host instead of APP_URL — that way it works on
     * localhost, staging, prod, sub-path installs, etc. without touching
     * .env.
     */
    public function getFlagUrlAttribute(): string
    {
        $placeholder = asset('assets/img/no-image-found.png');

        if (empty($this->flag)) {
            return $placeholder;
        }

        $filename = basename($this->flag);

        if (Storage::disk('public')->exists('flags/' . $filename)) {
            return asset('storage/flags/' . $filename);
        }

        return $placeholder;
    }
     protected static function booted()
    {
        static::deleting(function ($language) {
            // Delete the flag image from storage when the language is deleted
            if ($language->flag) {
                $filename = basename($language->flag);
                Storage::disk('public')->delete('flags/' . $filename);
            }
        });
    }
    public function getStatusTextAttribute(): string
    {
        return $this->status ? 'Active' : 'Inactive';
    }
    public function getStatusClassAttribute(): string
    {
        return $this->status ? 'badge-success' : 'badge-danger';
    }
    public function getStatusColorAttribute(): string
    {
        return $this->status ? 'green' : 'red';
    }
}