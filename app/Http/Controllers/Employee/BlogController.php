<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Language;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /** Shared with Blog model — keep both in sync. */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'blogs';

    /* ============================
        INDEX
    ============================ */
    public function index()
    {
        $blogs = Blog::with('language', 'updatedby')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employee.blog.index', compact('blogs'));
    }

    /* ============================
        CREATE
    ============================ */
    public function create()
    {
        return view('employee.blog.create', [
            'categories' => Category::latest()->get(),
            'languages'  => Language::latest()->get(),
            'stores'     => Store::latest()->get(),
        ]);
    }

    /* ============================
        STORE
    ============================ */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:blogs,slug',
            'title'            => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:255',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'content'          => 'nullable|string',
            'category_id'      => 'required|exists:categories,id',
            'status'           => 'nullable|boolean',
            'language_id'      => 'nullable|exists:languages,id',
            'store_id'         => 'nullable|exists:stores,id',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            );
        }

        $blog = Blog::create([
            'user_id'          => Auth::id(),
            'language_id'      => $validated['language_id'] ?? 1,
            'store_id'         => $validated['store_id'] ?? null,
            'name'             => $validated['name'],
            'slug'             => $validated['slug'],
            'title'            => $validated['title'] ?? null,
            'content'          => $validated['content'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'status'           => $validated['status'] ?? 0,
            'category_id'      => $validated['category_id'],
            'image'            => $image,
        ]);

        return redirect()
            ->route('employee.blog.show', $blog->id)
            ->with('success', 'Blog created successfully.');
    }

    /* ============================
        SHOW
    ============================ */
    public function show(Blog $blog)
    {
        return view('employee.blog.show', [
            'blog' => $blog,
        ]);
    }

    /* ============================
        EDIT
    ============================ */
    public function edit(Blog $blog)
    {
        return view('employee.blog.edit', [
            'blog'       => $blog,
            'categories' => Category::latest()->get(),
            'languages'  => Language::latest()->get(),
            'stores'     => Store::latest()->get(),
        ]);
    }

    /* ============================
        UPDATE
    ============================ */
    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:blogs,slug,' . $blog->id,
            'title'            => 'nullable|string|max:255',
            'content'          => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:255',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'category_id'      => 'required|exists:categories,id',
            'language_id'      => 'nullable|exists:languages,id',
            'store_id'         => 'nullable|exists:stores,id',
            'status'           => 'nullable|boolean',
        ]);

        // Preserve existing image unless a new one is uploaded.
        $newImage = $blog->image;

        if ($request->hasFile('image')) {
            $oldImage = $blog->image ? basename($blog->image) : null;

            // Upload FIRST — a failure leaves the row pointing at the
            // still-valid old file rather than a missing one.
            $newImage = $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            );

            // Only delete old file if the filename actually changed —
            // same slug + same extension = same filename = overwritten
            // in place, and deleting it would wipe the file we just wrote.
            if ($oldImage && $newImage && $oldImage !== $newImage) {
                $this->deleteImage($oldImage);
            }
        }

        $blog->update([
            'updated_id'       => Auth::id(),
            'language_id'      => $validated['language_id'] ?? $blog->language_id,
            'store_id'         => $validated['store_id'] ?? null,
            'name'             => $validated['name'],
            'slug'             => $validated['slug'],
            'title'            => $validated['title'] ?? null,
            'content'          => $validated['content'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'status'           => $validated['status'] ?? 0,
            'category_id'      => $validated['category_id'],
            'image'            => $newImage,
        ]);

        return redirect()
            ->route('employee.blog.show', $blog->id)
            ->with('success', 'Blog updated successfully.');
    }

    /* ============================
        DELETE SINGLE
    ============================ */
    public function destroy(Blog $blog): RedirectResponse
    {
        // Image cleanup handled by Blog::booted() deleting hook.
        $blog->delete();

        return redirect()
            ->route('employee.blog.index')
            ->with('success', 'Blog deleted successfully.');
    }

    /* ============================
        BULK DELETE
    ============================ */
    public function deleteSelected(Request $request): RedirectResponse
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No blogs selected.');
        }

        // Delete one-by-one so the Blog::booted() deleting hook fires
        // for each and cleans up its image. A single
        // Blog::whereIn('id', $ids)->delete() would bypass model events.
        Blog::whereIn('id', $ids)
            ->get()
            ->each(fn (Blog $blog) => $blog->delete());

        return redirect()
            ->route('employee.blog.index')
            ->with('success', 'Selected blogs deleted successfully.');
    }

    /* ------------------------------------------------------------------ */
    /* Image helpers                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Store the image on the public disk and return the filename only.
     * Filename = slug + extension (e.g. "my-first-blog.png").
     */
    private function uploadImage(UploadedFile $file, string $slug): string
    {
        $ext = strtolower(
            $file->extension() ?: $file->getClientOriginalExtension() ?: 'png'
        );

        $base = Str::slug($slug);
        if ($base === '') {
            $base = 'blog_' . Str::random(6);
        }

        $filename = $base . '.' . $ext;

        Storage::disk(self::DISK)->putFileAs(self::IMAGE_DIR, $file, $filename);

        return $filename;
    }

    private function deleteImage(string $filename): void
    {
        $path = self::IMAGE_DIR . '/' . basename($filename);

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}