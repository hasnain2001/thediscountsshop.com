<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Language;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    /** Shared with Slider model — keep both in sync. */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'sliders';

    /* ============================
        INDEX
    ============================ */
    public function index(Request $request)
    {
        $query = Slider::with('language')
            ->orderBy('sort_order', 'asc');

        if ($request->has('status')) {
            $status = $request->status === 'active' ? 1 : 0;
            $query->where('status', $status);
        }

        if ($request->has('language')) {
            $query->whereHas('language', function ($q) use ($request) {
                $q->where('code', $request->language);
            });
        }

        $languages = Language::all();

        $sliders = $query->paginate($request->per_page ?? 15)
            ->appends($request->query());

        return view('employee.slider.index', compact('sliders', 'languages'));
    }

    /* ============================
        CREATE
    ============================ */
    public function create()
    {
        $languages = Language::orderBy('created_at', 'desc')->get();
        $stores    = Store::orderBy('created_at', 'desc')->get();

        return view('employee.slider.create', compact('languages', 'stores'));
    }

    /* ============================
        STORE
    ============================ */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'        => 'nullable|string|max:255',
            'subtitle'     => 'nullable|string|max:255',
            'image'        => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link'         => 'nullable|url',
            'status'       => 'required|boolean',
            'sort_order'   => 'required|integer',
            'button_text'  => 'nullable|string|max:50',
            'store_id'     => 'required|exists:stores,id',
            'language_id'  => 'required|exists:languages,id',
        ]);

        $image = $this->uploadImage(
            $request->file('image'),
            $validated['title'] ?? 'slider'
        );

        Slider::create([
            'user_id'      => Auth::id(),
            'language_id'  => $validated['language_id'],
            'store_id'     => $validated['store_id'],
            'title'        => $validated['title'] ?? null,
            'subtitle'     => $validated['subtitle'] ?? null,
            'link'         => $validated['link'] ?? null,
            'status'       => $validated['status'],
            'sort_order'   => $validated['sort_order'],
            'button_text'  => $validated['button_text'] ?? null,
            'image'        => $image,
        ]);

        return redirect()
            ->route('employee.slider.index')
            ->with('success', 'Slider created successfully.');
    }

    /* ============================
        EDIT
    ============================ */
    public function edit(Slider $slider)
    {
        $languages = Language::orderBy('created_at', 'desc')->get();
        $stores    = Store::orderBy('created_at', 'desc')->get();

        return view('employee.slider.edit', compact('slider', 'languages', 'stores'));
    }

    /* ============================
        UPDATE
    ============================ */
    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $validated = $request->validate([
            'title'        => 'nullable|string|max:255',
            'subtitle'     => 'nullable|string|max:255',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link'         => 'nullable|url',
            'status'       => 'required|boolean',
            'sort_order'   => 'required|integer',
            'button_text'  => 'nullable|string|max:50',
            'store_id'     => 'required|exists:stores,id',
            'language_id'  => 'required|exists:languages,id',
        ]);

        // Preserve existing image unless a new one is uploaded.
        $newImage = $slider->image;

        if ($request->hasFile('image')) {
            $oldImage = $slider->image ? basename($slider->image) : null;

            // Upload FIRST — a failure leaves the row pointing at the
            // still-valid old file rather than a missing one.
            $newImage = $this->uploadImage(
                $request->file('image'),
                $validated['title'] ?? $slider->title ?? 'slider'
            );

            // Only delete old file if the filename actually changed.
            if ($oldImage && $newImage && $oldImage !== $newImage) {
                $this->deleteImage($oldImage);
            }
        }

        $slider->update([
            'updated_id'   => Auth::id(),
            'language_id'  => $validated['language_id'],
            'store_id'     => $validated['store_id'],
            'title'        => $validated['title'] ?? null,
            'subtitle'     => $validated['subtitle'] ?? null,
            'link'         => $validated['link'] ?? null,
            'status'       => $validated['status'],
            'sort_order'   => $validated['sort_order'],
            'button_text'  => $validated['button_text'] ?? null,
            'image'        => $newImage,
        ]);

        return redirect()
            ->route('employee.slider.index')
            ->with('success', 'Slider updated successfully.');
    }

    /* ============================
        DELETE SINGLE
    ============================ */
    public function destroy(Slider $slider): RedirectResponse
    {
        // Image cleanup handled by Slider::booted() deleting hook.
        $slider->delete();

        return redirect()
            ->route('employee.slider.index')
            ->with('success', 'Slider deleted successfully.');
    }

    /* ============================
        BULK DELETE
    ============================ */
    public function deleteSelected(Request $request): RedirectResponse
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No sliders selected.');
        }

        // One-by-one so the Slider::booted() deleting hook fires and
        // cleans up each image. A single
        // Slider::whereIn('id', $ids)->delete() would bypass model events.
        Slider::whereIn('id', $ids)
            ->get()
            ->each(fn (Slider $slider) => $slider->delete());

        return redirect()
            ->route('employee.slider.index')
            ->with('success', 'Selected sliders deleted successfully.');
    }

    /* ============================
        EXPORT
    ============================ */
    public function export(Request $request)
    {
        $query = Slider::query();

        if ($request->filled('status')) {
            $status = $request->status === 'active' ? 1 : 0;
            $query->where('status', $status);
        }

        if ($request->filled('language')) {
            $query->whereHas('language', function ($q) use ($request) {
                $q->where('code', $request->language);
            });
        }

        $sliders = $query->get();
        $fileName = 'sliders-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Cache-Control'       => 'no-store, no-cache',
        ];

        $columns = [
            'ID', 'Title', 'Image', 'Status', 'Link',
            'Sort Order', 'Language', 'Created At',
        ];

        $callback = function () use ($sliders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($sliders as $slider) {
                fputcsv($file, [
                    $slider->id,
                    $slider->title,
                    // Use the accessor so the URL matches wherever the
                    // file actually lives (no more asset('uploads/…')).
                    $slider->image ? $slider->image_url : 'No Image',
                    $slider->status ? 'Active' : 'Inactive',
                    $slider->link,
                    $slider->sort_order,
                    $slider->language->name ?? 'N/A',
                    optional($slider->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /* ------------------------------------------------------------------ */
    /* Image helpers                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Store the image on the public disk and return the filename only.
     * Filename = slug + timestamp + extension (e.g. "summer-sale-1712345678.png").
     *
     * The timestamp+random suffix prevents collisions when two sliders
     * are created in the same second with the same title, and makes the
     * URL change on re-upload (avoids browser cache showing the old image).
     */
    private function uploadImage(UploadedFile $file, string $slugSource): string
    {
        $ext = strtolower(
            $file->extension() ?: $file->getClientOriginalExtension() ?: 'png'
        );

        $base = Str::slug($slugSource);
        if ($base === '') {
            $base = 'slider';
        }

        $filename = $base . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . $ext;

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