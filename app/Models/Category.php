<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    /** Shared with CategoryController — keep both in sync. */
    private const IMAGE_DIR = 'category';

    protected $fillable = [
        'name',
        'slug',
        'top_category',
        'status',
        'image',
        'title',
        'meta_keyword',
        'meta_description',
        'user_id',
        'updated_at',
        'created_id',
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

    public function stores()
    {
        return $this->hasMany(Store::class, 'category_id');
    }
        public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }

    /* ---------- Image accessor ---------- */

    /**
     * Public URL for the category image, or a placeholder.
     *
     * Files live in storage/app/public/category/<basename> and are served
     * via /storage/category/<basename> (requires `php artisan storage:link`).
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
     * Alias kept for any view/code still reading $category->flag_url.
     */
    public function getFlagUrlAttribute(): string
    {
        return $this->image_url;
    }

    /* ---------- File cleanup ---------- */

    protected static function booted(): void
    {
        static::deleting(function (Category $category) {
            if (empty($category->image)) {
                return;
            }

            $path = self::IMAGE_DIR . '/' . basename($category->image);

            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        });
    }
}