<?php

namespace App\Http\Controllers\Admin;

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

    /* ==================================================================
     * INDEX — returns view for normal requests, JSON for AJAX
     * ================================================================== */
    public function index(Request $request)
    {
        $languages        = Language::whereHas('stores')->orderBy('name')->get();
        $selectedLanguage = $request->input('language_id');

        if ($request->ajax() || $request->wantsJson()) {
            return $this->storesJson($request);
        }

        return view('admin.stores.index', compact('languages', 'selectedLanguage'));
    }

    /* ==================================================================
     * Base query — JOINs so we can sort & search by related names
     * ================================================================== */
    protected function buildStoresQuery(Request $request)
    {
        $search     = trim((string) $request->input('search', ''));
        $languageId = $request->input('language_id');

        $sortable = [
            'id'         => 'stores.id',
            'name'       => 'stores.name',
            'status'     => 'stores.status',
            'created_at' => 'stores.created_at',
            'updated_at' => 'stores.updated_at',
            'category'   => 'categories.name',
            'network'    => 'networks.name',
            'language'   => 'languages.name',
        ];

        $sortBy  = $request->input('sort_by', 'created_at');
        $sortDir = strtolower((string) $request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $sortCol = $sortable[$sortBy] ?? 'stores.created_at';

        return Store::query()
            ->select([
                'stores.id', 'stores.slug', 'stores.name', 'stores.category_id',
                'stores.user_id', 'stores.network_id', 'stores.image',
                'stores.created_at', 'stores.status', 'stores.updated_id',
                'stores.updated_at', 'stores.language_id',
            ])
            ->leftJoin('categories', 'categories.id', '=', 'stores.category_id')
            ->leftJoin('networks',   'networks.id',   '=', 'stores.network_id')
            ->leftJoin('languages',  'languages.id',  '=', 'stores.language_id')
            ->with([
                'user:id,name',
                'updatedby:id,name',
                'category:id,name',
                'network:id,name',
                'language:id,name',
            ])
            ->when($languageId, fn ($q) => $q->where('stores.language_id', $languageId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('stores.name',       'like', "%{$search}%")
                      ->orWhere('stores.slug',     'like', "%{$search}%")
                      ->orWhere('categories.name', 'like', "%{$search}%")
                      ->orWhere('networks.name',   'like', "%{$search}%")
                      ->orWhere('languages.name',  'like', "%{$search}%");
                });
            })
            ->orderBy($sortCol, $sortDir)
            ->orderBy('stores.id', 'desc');
    }

    /* ==================================================================
     * JSON endpoint for the custom table
     * ================================================================== */
    protected function storesJson(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $perPage = max(1, min($perPage, 100));

        $sortBy  = $request->input('sort_by', 'created_at');
        $sortDir = strtolower((string) $request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $paginator = $this->buildStoresQuery($request)->paginate($perPage);

        $data = collect($paginator->items())->map(fn (Store $store) => [
            'id'              => $store->id,
            'name'            => $store->name,
            'slug'            => $store->slug,
            'image_url'       => $store->image_url,
            'user_name'       => optional($store->user)->name,
            'category_name'   => optional($store->category)->name,
            'network_name'    => optional($store->network)->name,
            'language_name'   => optional($store->language)->name,
            'status'          => (bool) $store->status,
            'created_at'      => optional($store->created_at)->format('M d, Y'),
            'updated_at'      => optional($store->updated_at)->format('M d, Y'),
            'updated_by_name' => optional($store->updatedby)->name,
            'urls' => [
                'edit'    => route('admin.store.edit', $store->id),
                'show'    => route('admin.store.show', $store->id),
                'front'   => route('store.detail', $store->slug),
                'destroy' => route('admin.store.destroy', $store->id),
            ],
        ]);

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'from'         => $paginator->firstItem(),
                'to'           => $paginator->lastItem(),
            ],
            'sort'    => ['by' => $sortBy, 'dir' => $sortDir],
            'filters' => [
                'search'      => $request->input('search', ''),
                'language_id' => $request->input('language_id', ''),
            ],
        ]);
    }

    /* ==================================================================
     * CREATE
     * ================================================================== */
    public function create()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        $networks   = Network::orderBy('created_at', 'desc')->get();
        $languages  = Language::orderBy('created_at', 'desc')->get();

        return view('admin.stores.create', compact('categories', 'networks', 'languages'));
    }

    /* ==================================================================
     * STORE
     * ================================================================== */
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
            ->route('admin.store.show', $store->id)
            ->with('success', 'Store created successfully.');
    }

    /* ==================================================================
     * SHOW
     * ================================================================== */
    public function show(Store $store)
    {
        if (!$store) {
            abort(404);
        }

        $coupons = Coupon::with('user')
            ->where('store_id', $store->id)
            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
            ->get();

        $stores    = Store::with('user', 'language', 'category', 'network')
            ->orderBy('created_at', 'desc')
            ->get();
        $languages = Language::orderBy('created_at', 'desc')->get();

        return view('admin.stores.show', compact('store', 'coupons', 'stores', 'languages'));
    }

    /* ==================================================================
     * EDIT
     * ================================================================== */
    public function edit(Store $store)
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        $networks   = Network::orderBy('created_at', 'desc')->get();
        $languages  = Language::orderBy('created_at', 'desc')->get();

        return view('admin.stores.edit', compact('store', 'categories', 'networks', 'languages'));
    }

    /* ==================================================================
     * UPDATE
     * ================================================================== */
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

        $newImage = $store->image;

        if ($request->hasFile('image')) {
            $oldImage = $store->image ? basename($store->image) : null;

            $newImage = $this->uploadImage(
                $request->file('image'),
                $validated['slug'] ?? $validated['name']
            );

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
            ->route('admin.store.show', $store->id)
            ->with('success', 'Store updated successfully.');
    }

    /* ==================================================================
     * DESTROY — returns JSON for AJAX, redirect otherwise
     * ================================================================== */
    public function destroy(Request $request, $id)
    {
        $store = Store::findOrFail($id);
        $store->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()
            ->route('admin.store.index')
            ->with('success', 'Store deleted successfully.');
    }

    /* ==================================================================
     * Image helpers
     * ================================================================== */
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