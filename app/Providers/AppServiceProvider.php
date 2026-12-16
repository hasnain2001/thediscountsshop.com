<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;
use App\Models\Store;
use App\Models\Blog;
use App\Models\Category;
use App\Observers\SitemapObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->ensureStorageDirectories();
        $this->ensureStorageLinks();

        Store::observe(SitemapObserver::class);
        Blog::observe(SitemapObserver::class);
        Category::observe(SitemapObserver::class);
    }

    /**
     * Ensure the standard storage directories exist so uploads never fail.
     * Matches the folders your models expect under storage/app/public/.
     */
    protected function ensureStorageDirectories(): void
    {
        $dirs = [
            storage_path('app/public'),
            storage_path('app/public/blogs'),
            storage_path('app/public/stores'),
            storage_path('app/public/categories'),
        ];

        foreach ($dirs as $dir) {
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
        }
    }

    /**
     * Ensure symlinks exist:
     *
     *   public/storage → storage/app/public   (Laravel standard — used by
     *                                          Storage::disk('public') and
     *                                          asset('storage/...'))
     *
     *   public/uploads → storage/app/uploads  (legacy — kept for any old
     *                                          reference to /uploads/…)
     */
    protected function ensureStorageLinks(): void
    {
        // ---- Standard Laravel storage link ----
        $publicStorage = public_path('storage');
        $storageTarget = storage_path('app/public');

        if (! file_exists($publicStorage) && ! is_link($publicStorage)) {
            @symlink($storageTarget, $publicStorage);
        }

        // ---- Legacy uploads link ----
        $legacyTarget = storage_path('app/uploads');
        $legacyLink   = public_path('uploads');

        if (File::isDirectory($legacyTarget)
            && ! file_exists($legacyLink)
            && ! is_link($legacyLink)) {
            @symlink($legacyTarget, $legacyLink);
        }
    }
}