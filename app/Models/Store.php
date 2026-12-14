<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Store extends Model
{
    use HasFactory;

    /** Shared with StoreController — keep both in sync. */
    private const IMAGE_DIR = 'stores';

    protected $fillable = [
        'name', 'url', 'destination_url', 'top_store', 'description', 'about',
        'slug', 'top_category', 'status', 'image', 'title', 'meta_keyword',
        'meta_description', 'created_at', 'updated_at', 'deleted_at', 'content',
        'user_id', 'category_id', 'updated_id', 'network_id', 'language_id',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /* ---------- Relations ---------- */

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class, 'store_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updatedby()
    {
        return $this->belongsTo(User::class, 'updated_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function network()
    {
        return $this->belongsTo(Network::class, 'network_id');
    }

    /* ---------- Image accessor ---------- */

    /**
     * Public URL for the store image, or a placeholder.
     *
     * Files live in storage/app/public/stores/<basename> and are served
     * via /storage/stores/<basename> (requires `php artisan storage:link`).
     *
     * Uses asset() (not Storage::url()) so the URL follows the current
     * request host — works on localhost, staging, prod, sub-paths.
     */
    public function getImageUrlAttribute(): string
    {
        $placeholder = asset('assets/img/no-image-found.png');

        if (empty($this->image)) {
            return $placeholder;
        }

        $filename = basename($this->image);
        $path     = self::IMAGE_DIR . '/' . $filename;

        if (!Storage::disk('public')->exists($path)) {
            return $placeholder;
        }

        return asset('storage/' . $path);
    }

    /**
     * Alias kept for any view/code still reading $store->flag_url.
     */
    public function getFlagUrlAttribute(): string
    {
        return $this->image_url;
    }

    /* ---------- File cleanup ---------- */

    protected static function booted(): void
    {
        static::deleting(function (Store $store) {
            if (empty($store->image)) {
                return;
            }

            $path = self::IMAGE_DIR . '/' . basename($store->image);

            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        });
    }
}