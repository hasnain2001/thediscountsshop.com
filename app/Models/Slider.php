<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    public const IMAGE_DIR = 'sliders';

    /** Legacy location — files here are still cleaned up by orphan sweep. */
    public const LEGACY_DIR = 'storage/app/public/sliders';

    protected $fillable = [
        'title', 'subtitle', 'image', 'link', 'sort_order', 'status',
        'language_id', 'store_id', 'button_text', 'user_id', 'updated_id',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /* ---------- Relations ---------- */
    public function language()  { return $this->belongsTo(Language::class, 'language_id'); }
    public function store()     { return $this->belongsTo(Store::class, 'store_id'); }
    public function user()      { return $this->belongsTo(User::class, 'user_id'); }
    public function updatedby() { return $this->belongsTo(User::class, 'updated_id'); }

    /* ---------- Accessor ---------- */

    public function getImageUrlAttribute(): string
    {
        $placeholder = asset('assets/img/no-image-found.png');

        if (empty($this->image)) {
            return $placeholder;
        }

        $filename = basename($this->image);

        // Current location
        if (Storage::disk('public')->exists(self::IMAGE_DIR . '/' . $filename)) {
            return asset('storage/' . self::IMAGE_DIR . '/' . $filename);
        }

        // Legacy location
        if (is_file(public_path(self::LEGACY_DIR . '/' . $filename))) {
            return asset(self::LEGACY_DIR . '/' . $filename);
        }

        return $placeholder;
    }

    public function getFlagUrlAttribute(): string
    {
        return $this->image_url;
    }

    /* ---------- File cleanup on delete ---------- */

    protected static function booted(): void
    {
        static::deleting(function (Slider $slider) {
            if (empty($slider->image)) {
                return;
            }

            $filename = basename($slider->image);

            $path = self::IMAGE_DIR . '/' . $filename;
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            $legacy = public_path(self::LEGACY_DIR . '/' . $filename);
            if (is_file($legacy)) {
                @unlink($legacy);
            }
        });
    }

    /* ==================================================================
     |  ORPHAN CLEANUP
     ================================================================== */

    /**
     * Filenames currently referenced by the DB.
     * Normalized: trimmed + lowercase so trailing spaces / case
     * mismatches don't hide orphans.
     */
    private static function referencedFilenames(): array
    {
        return self::query()
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->pluck('image')
            ->map(fn (string $img) => strtolower(trim(basename($img))))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Files present in a given directory (basename only).
     */
    private static function filesInDirectory(string $absoluteDir): array
    {
        if (! is_dir($absoluteDir)) {
            return [];
        }

        return collect(glob($absoluteDir . '/*'))
            ->filter(fn ($f) => is_file($f))
            ->map(fn ($f) => basename($f))
            ->values()
            ->all();
    }

    /**
     * Find orphan files across both current and legacy locations.
     *
     * @return array{
     *     current: array<string>,
     *     legacy:  array<string>
     * }
     */
    public static function findOrphanImages(): array
    {
        $referenced = self::referencedFilenames();

        $isOrphan = fn (string $file) => ! in_array(strtolower(trim($file)), $referenced, true);

        $currentDir = Storage::disk('public')->path(self::IMAGE_DIR);
        $legacyDir  = public_path(self::LEGACY_DIR);

        $currentOrphans = array_values(array_filter(
            self::filesInDirectory($currentDir),
            $isOrphan
        ));

        $legacyOrphans = array_values(array_filter(
            self::filesInDirectory($legacyDir),
            $isOrphan
        ));

        return [
            'current' => $currentOrphans,
            'legacy'  => $legacyOrphans,
        ];
    }

    /**
     * Delete orphans from both locations.
     *
     * @return array{
     *     deleted: array<string>,
     *     failed:  array<string>
     * }
     */
    public static function deleteOrphanImages(): array
    {
        $orphans = self::findOrphanImages();
        $disk    = Storage::disk('public');

        $deleted = [];
        $failed  = [];

        // Current location
        foreach ($orphans['current'] as $filename) {
            $path = self::IMAGE_DIR . '/' . $filename;
            try {
                if ($disk->exists($path) && $disk->delete($path)) {
                    $deleted[] = $filename;
                } else {
                    $failed[] = $filename;
                }
            } catch (\Throwable $e) {
                Log::warning('Slider orphan delete failed (current): ' . $e->getMessage(), [
                    'path' => $path,
                ]);
                $failed[] = $filename;
            }
        }

        // Legacy location
        foreach ($orphans['legacy'] as $filename) {
            $absolute = public_path(self::LEGACY_DIR . '/' . $filename);
            try {
                if (is_file($absolute) && @unlink($absolute)) {
                    $deleted[] = $filename;
                } else {
                    $failed[] = $filename;
                }
            } catch (\Throwable $e) {
                Log::warning('Slider orphan delete failed (legacy): ' . $e->getMessage(), [
                    'path' => $absolute,
                ]);
                $failed[] = $filename;
            }
        }

        return [
            'deleted' => $deleted,
            'failed'  => $failed,
        ];
    }
}