<?php

namespace App\Http\Controllers\Employee;
use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Language;
use App\Models\Category;
use App\Models\Network;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    private const DISK      = 'public';
    private const IMAGE_DIR = 'stores';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $languages = Language::whereHas('stores')->get();
        $selectedLanguage = $request->input('language_id');
        $query = Store::select('id', 'slug', 'name', 'category_id', 'user_id', 'network_id', 'image', 'created_at', 'status', 'updated_id', 'updated_at', 'language_id')
            ->with('user', 'updatedby', 'language', 'network')
            ->when($selectedLanguage, function($query) use ($selectedLanguage) {
                return $query->where('language_id', $selectedLanguage);
            })
            ->orderBy('created_at', 'desc');
        if ($request->ajax()) {
            $stores = $query->limit(200)->get();

            return response()->json([
                'html' => view('employee.stores.partials.store-list', compact('stores'))->render()
            ]);
        }
        $stores = $query->get();

        return view('employee.stores.index', compact('stores', 'languages', 'selectedLanguage'));
    }

    /**
     * Show the form for creating a new resource.
     */
       public function create()
    {
      $categories = Category::orderBy('created_at', 'desc')->get();
        $networks = Network::orderBy('created_at', 'desc')->get();
        $languages = language::orderBy('created_at', 'desc')->get();
        return view('employee.stores.create', compact('categories', 'networks', 'languages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:stores,slug',
            'status'           => 'required|boolean',
            'url'              => 'required|url',
            'image'            => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title'            => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable',
            'meta_description' => 'nullable|string|max:255',
            'content'          => 'nullable|string',
            'about'            => 'nullable|string',
            'description'      => 'nullable|string',
            'language_id'      => 'required|exists:languages,id',
            'category_id'      => 'required|exists:categories,id',
            'network_id'       => 'nullable|exists:networks,id',
            'top_store'        => 'nullable|boolean',
            'destination_url'  => 'required|url',
        ]);

        $store = Store::create([
            'user_id'          => Auth::id(),
            'language_id'      => $validated['language_id'],
            'category_id'      => $validated['category_id'],
            'network_id'       => $validated['network_id'] ?? null,
            'top_store'        => $validated['top_store'] ?? 0,
            'destination_url'  => $validated['destination_url'] ?? null,
            'name'             => $validated['name'],
            'slug'             => $validated['slug'],
            'status'           => $validated['status'],
            'title'            => $validated['title'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'content'          => $validated['content'] ?? null,
            'about'            => $validated['about'] ?? null,
            'description'      => $validated['description'],
            'url'              => $validated['url'],
            'image'            => $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            ),
        ]);

        return redirect()
            ->route('employee.store.show', $store->id)
            ->with('success', 'Store created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Store $store)
    {

        if (!$store) {
            abort(404);
        }

        // Get related coupons
        $coupons = Coupon::with('user')
            ->where('store_id', $store->id)
            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
            ->get();
        $stores = Store::with('user', 'language', 'category', 'network')->orderBy('created_at', 'desc')->get();
        $languages = language::orderBy('created_at', 'desc')->get();

        return view('employee.stores.show', compact('store', 'coupons', 'stores', 'languages'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Store $store)
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        $networks = Network::orderBy('created_at', 'desc')->get();
        $languages = Language::orderBy('created_at', 'desc')->get();
        return view('employee.stores.edit', compact('store', 'categories', 'networks', 'languages'));
    }

    /**
     * Update the specified resource in storage.
     */

   public function update(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:stores,slug,' . $store->id,
            'status'           => 'required|boolean',
            'url'              => 'required|url',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title'            => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable',
            'meta_description' => 'nullable|string|max:255',
            'content'          => 'nullable|string',
            'about'            => 'nullable|string',
            'description'      => 'nullable|string',
            'language_id'      => 'required|exists:languages,id',
            'category_id'      => 'required|exists:categories,id',
            'network_id'       => 'nullable|exists:networks,id',
            'top_store'        => 'nullable|boolean',
            'destination_url'  => 'required|url',
        ]);

        // Preserve existing image unless a new one is uploaded.
        $newImage = $store->image;

        if ($request->hasFile('image')) {
            $oldImage = $store->image ? basename($store->image) : null;

            // Upload FIRST — a failure here leaves the row pointing at
            // the still-valid old file rather than a missing one.
            $newImage = $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            );

            // Only delete the old file if the filename actually changed —
            // same slug + same extension = same filename = overwritten in
            // place, and deleting it would wipe the file we just wrote.
            if ($oldImage && $newImage && $oldImage !== $newImage) {
                $this->deleteImage($oldImage);
            }
        }

        $store->update([
            'updated_id'       => Auth::id(),
            'language_id'      => $validated['language_id'],
            'category_id'      => $validated['category_id'],
            'network_id'       => $validated['network_id'] ?? null,
            'top_store'        => $validated['top_store'] ?? 0,
            'destination_url'  => $validated['destination_url'] ?? null,
            'name'             => $validated['name'],
            'slug'             => $validated['slug'],
            'status'           => $validated['status'],
            'title'            => $validated['title'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'content'          => $validated['content'] ?? null,
            'about'            => $validated['about'] ?? null,
            'description'      => $validated['description'],
            'url'              => $validated['url'],
            'image'            => $newImage,
        ]);

        return redirect()
            ->route('employee.store.show', $store->id)
            ->with('success', 'Store updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
      public function destroy(Store $store): RedirectResponse
    {
        // Image cleanup handled by Store::booted() deleting hook.
        $store->delete();

        return redirect()
            ->route('employee.store.index')
            ->with('success', 'Store deleted successfully.');
    }
      /* ------------------------------------------------------------------ */
    /* Image helpers                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Store the image on the public disk and return the filename only.
     * Filename = slug + extension (e.g. "amazon.png").
     */
    private function uploadImage(UploadedFile $file, string $slug): string
    {
        $ext = strtolower(
            $file->extension() ?: $file->getClientOriginalExtension() ?: 'png'
        );

        $base = Str::slug($slug);
        if ($base === '') {
            $base = 'store_' . Str::random(6);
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
