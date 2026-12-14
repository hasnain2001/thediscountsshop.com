<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /** Shared with Category model — keep both in sync. */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'category';

    public function index()
    {
        $categories = Category::with('user', 'updatedby')->get();

        return view('employee.category.index', compact('categories'));
    }

    public function create()
    {
        return view('employee.category.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:categories,slug',
            'top_category'     => 'nullable|integer',
            'status'           => 'required|boolean',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title'            => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            );
        }

        Category::create([
            'user_id'          => Auth::id(),
            'name'             => $validated['name'],
            'slug'             => $validated['slug'],
            'top_category'     => $validated['top_category'] ?? null,
            'status'           => $validated['status'],
            'title'            => $validated['title'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'image'            => $image,
        ]);

        return redirect()
            ->route('employee.category.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('employee.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'top_category'     => 'nullable|integer',
            'status'           => 'required|boolean',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title'            => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        // Preserve existing image unless a new one is uploaded.
        $newImage = $category->image;

        if ($request->hasFile('image')) {
            $oldImage = $category->image ? basename($category->image) : null;

            // Upload FIRST — a failure leaves the row pointing at the
            // still-valid old file rather than a missing one.
            $newImage = $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            );

            // Only delete the old file if the filename actually changed.
            // Same slug + same extension = same filename = overwritten
            // in place, and deleting it would wipe the file we just wrote.
            if ($oldImage && $newImage && $oldImage !== $newImage) {
                $this->deleteImage($oldImage);
            }
        }

        $category->update([
            'updated_id'       => Auth::id(),
            'name'             => $validated['name'],
            'slug'             => $validated['slug'],
            'top_category'     => $validated['top_category'] ?? null,
            'status'           => $validated['status'],
            'title'            => $validated['title'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'image'            => $newImage,
        ]);

        return redirect()
            ->route('employee.category.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Image cleanup handled by Category::booted() deleting hook.
        $category->delete();

        return redirect()
            ->route('employee.category.index')
            ->with('success', 'Category deleted successfully.');
    }

    /* ------------------------------------------------------------------ */
    /* Image helpers                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Store the image on the public disk and return the filename only.
     * Filename = slug + extension (e.g. "electronics.png").
     */
    private function uploadImage(UploadedFile $file, string $slug): string
    {
        $ext = strtolower(
            $file->extension() ?: $file->getClientOriginalExtension() ?: 'png'
        );

        $base = Str::slug($slug);
        if ($base === '') {
            $base = 'category_' . Str::random(6);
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