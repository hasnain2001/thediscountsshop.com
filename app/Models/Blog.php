<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    /** Shared with BlogController — keep both in sync. */
    private const IMAGE_DIR = 'blogs';

    protected $fillable = [
        'name',
        'slug',
        'title',
        'content',
        'image',
        'status',
        'meta_keyword',
        'meta_description',
        'category_id',
        'language_id',
        'store_id',
        'user_id',
        'updated_id',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /* ---------- Relations ---------- */

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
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

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    /* ---------- Image accessor ---------- */

    /**
     * Public URL for the blog image, or a placeholder.
     *
     * Files live in storage/app/public/blogs/<basename> and are served
     * via /storage/blogs/<basename> (requires `php artisan storage:link`).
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
     * Alias kept for any view/code still reading $blog->flag_url.
     */
    public function getFlagUrlAttribute(): string
    {
        return $this->image_url;
    }

    /* ---------- File cleanup ---------- */

    protected static function booted(): void
    {
        static::deleting(function (Blog $blog) {
            if (empty($blog->image)) {
                return;
            }

            $path = self::IMAGE_DIR . '/' . basename($blog->image);

            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        });
    }
}