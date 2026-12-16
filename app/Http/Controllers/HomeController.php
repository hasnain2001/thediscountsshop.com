<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Coupon;
use App\Models\Language;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $lang = null)
    {
        $languageCode = $lang ?? 'en';
        app()->setLocale($languageCode);

        $language = Language::where('code', $languageCode)->firstOr(function () {
            abort(404, 'Language not found');
        });

        /* ---------- Top categories (marquee + filter pills) ---------- */
        $categories = Category::where('status', 1)
            ->where('top_category', 1)
            ->limit(10)
            ->get();

        /* ---------- Fetch plenty of blogs so all sections have content ---------- */
        $blogs = Blog::with('category')
            ->where('status', 1)
            ->where('language_id', $language->id)
            ->orderBy('created_at', 'desc')
            ->take(30)
            ->get();

        /* ============================================================
        HERO BLOG — the one where top_blog = 1
        Fallback: newest blog
        ============================================================ */
        $heroBlog = $blogs->firstWhere('top_blog', 1); // fast path — in fetched set

        if (! $heroBlog) {
            // Slow path — look for older top blogs outside the fetched window
            try {
                $heroBlog = Blog::with('category')
                    ->where('status', 1)
                    ->where('language_id', $language->id)
                    ->where('top_blog', 1)
                    ->orderBy('created_at', 'desc')
                    ->first();
            } catch (\Throwable $e) {
                // Column doesn't exist or query failed — silently fall back
            }
        }

        if (! $heroBlog) {
            $heroBlog = $blogs->get(0); // ultimate fallback — newest
        }

        /* ============================================================
        FEATURED + MINIS — exclude the hero to avoid duplication
        ============================================================ */
        $nonHero = $blogs->reject(function ($b) use ($heroBlog) {
            return $heroBlog && $b->id === $heroBlog->id;
        })->values();

        $featured  = $nonHero->get(0);
        $miniBlogs = $nonHero->slice(1, 2);

        /* ============================================================
        LATEST — newest 9 blogs (so brand new posts always appear here)
        ============================================================ */
        $latest = $blogs->take(9);

        /* ============================================================
        BLOGS BY CATEGORY — Fashion, Apparel and Clothing, Pets
        ============================================================ */
        $featuredCategoryNames = [
            'Fashion',
            'Apparel and Clothing',
            'Pets',
        ];

        $categorySections = collect();

        foreach ($featuredCategoryNames as $name) {
            $slug = \Illuminate\Support\Str::slug($name);

            $category = Category::where('status', 1)
                ->where(function ($q) use ($name, $slug) {
                    $q->whereRaw('LOWER(name) = ?', [strtolower($name)])
                    ->orWhere('slug', $slug);
                })
                ->first();

            if (! $category) continue;

            $catBlogs = Blog::with('category')
                ->where('category_id', $category->id)
                ->where('status', 1)
                ->where('language_id', $language->id)
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();

            if ($catBlogs->count() === 0) continue;

            $categorySections->push([
                'category' => $category,
                'blogs'    => $catBlogs,
            ]);
        }

        return view('welcome', compact(
            'categories',
            'blogs',
            'heroBlog',
            'featured',
            'miniBlogs',
            'latest',
            'categorySections'
        ));
    }

    public function stores(Request $request , $lang = 'en')
    {
        app()->setLocale($lang);
        // Set the locale based on the provided language code
        $language = Language::where('code', $lang)->first();
        if (!$language) {
            abort(404, 'Language not found');
        }
        // Filter stores by language_id
        $stores = Store::where('status', 1)
            ->withCount('coupons')
            ->where('language_id', $language->id)
            ->distinct()
            ->orderBy('created_at','desc')
            ->paginate(40);

        return view('front-end.stores', compact('stores'));
    }


    public function StoreDetails($lang = 'en', $slug, Request $request)
    {
       
        app()->setLocale($lang);


        $store = Store::with('language')->where('slug', $slug)->first();

        if (!$store) {
            abort(404); 
        }

        if (!$store->language) {
            return response()->json(['error' => 'No language select for this store.'], 404);
        }


        if ($lang !== $store->language->code) {
            return redirect()->route('store_details.withLang', [
                'lang' => $store->language->code,
                'slug' => $slug
            ]);
        }

        $sort = $request->query('sort', 'all');
        if ($sort === 'codes')
        {
            $coupons = Coupon::where('status', 1)->where('store_id', $store->id)
                            ->whereNotNull('code')
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->where('language_id', $store->language_id)
                            ->get();
        }
        elseif ($sort === 'deals')
        {
            $coupons = Coupon::where('status', 1)->where('store_id', $store->id)
                            ->whereNull('code')
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->where('language_id', $store->language_id)
                            ->get();
        }
         elseif ($sort === 'latest')
        {
            $coupons = Coupon::where('status', 1)->where('store_id', $store->id)
                            ->orderByDesc('created_at')
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->where('language_id', $store->language_id)
                            ->get();
        }
           elseif ($sort === 'popular')
        {
            $coupons = Coupon::where('status', 1)->where('store_id', $store->id)
                            ->orderByRaw("CASE WHEN authentication = 'featured' THEN 1 ELSE 2 END")
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->where('language_id', $store->language_id)
                            ->get();
        }
        elseif ($sort === 'expiring')
            {
                $coupons = Coupon::    where('status', 1)->where('store_id', $store->id)
                    ->where('language_id', $store->language_id)
                    ->orderByRaw("CASE WHEN ending_date >= NOW() THEN 0 ELSE 1 END")
                    ->orderBy('ending_date', 'asc')
                    ->get();
            }

        else
        {
            $coupons = Coupon::where('status', 1)
            ->where('store_id', $store->id)
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->get();
        }

        $codeCount = Coupon::where('status', 1)->where('store_id', $store->id)
                            ->whereNotNull('code')
                            ->where('language_id', $store->language_id)
                            ->count();
        $dealCount = Coupon::where('status', 1)->where('store_id', $store->id)
                            ->whereNull('code')
                            ->where('language_id', $store->language_id)
                            ->count();

        $relatedStores = Store::where('category_id', $store->category_id)
                    ->where('id', '!=', $store->id)
                    ->where('language_id', $store->language_id)
                    ->orderBy('created_at','desc')
                    ->take(12)
                    ->get();
        $relatedblogs = Blog::where('status', 1)
        ->where('store_id', $store->id)
            ->where('language_id', $store->language_id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('front-end.store_detail', compact('store', 'coupons', 'relatedStores','relatedblogs','codeCount', 'dealCount'));
    }

    public function category($lang = 'en')
    {
        app()->setLocale($lang);
        $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });
        $categories = Category::where('status', 1)->get();

        return view('front-end.category', compact('categories'));
    }


     public function category_detail( $slug, Request $request)
    {
        $category = Category::where('slug', $slug)->first();

        $relatedblogs = Blog::where('category_id', $category->id)
                 ->where('status',1)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        $stores = Store::where('category_id', $category->id)

        ->get();

        return view('front-end.category_detail', compact('category','relatedblogs','stores'));
    }

    public function blog(Request $request, $lang = 'en')
    {
        app()->setLocale($lang);

        // Fetch the language, or default to English
        $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });

        // Base query
        $query = Blog::with(['language', 'category', 'user'])
            ->where('language_id', $language->id)
            ->where('status', 1);

        // Apply Category Filter
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Fetch Blogs (paginate 9 so it forms a perfect 3x3 grid)
        $blogs = $query->orderBy('created_at', 'desc')->paginate(9)->withQueryString();

        // Fetch Categories for the filter pills
        $categories = Category::where('status', 1)
            ->limit(12)
            ->get();

        return view('front-end.blog', compact('blogs', 'categories'));
    }

    public function blog_detail($lang = 'en', $slug, Request $request)
    {
       app()->setLocale($lang);
       $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });
        
        // Use the slug directly without converting
        $blog = Blog::with('language')->where('slug', $slug)->first();
        
        if (!$blog) {
            abort(404, 'Blog not found');
        }
        
        if (!$blog->language) {
            return response()->json(['error' => 'No language select for this blog.'], 404);
        }
        
        if ($lang !== $blog->language->code) {
            return redirect()->route('blog-details.withLang', [ 'lang' => $blog->language->code,
                'slug' => $slug
            ]);
        }
        
        $relatedBlogs = Blog::where('category_id', $blog->category_id)
                ->where('id', '!=', $blog->id)
                ->where('language_id', $language->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        $relatedstores = Store::where('category_id', $blog->category_id)
        ->where('language_id', $blog->language_id)->get();

        return view('front-end.blog_detail', compact('blog', 'relatedBlogs','relatedstores'));
    }

    public function coupons ($lang = 'en')
    {
        app()->setLocale($lang);

        // Fetch the language, or default to English
        $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });

        // Filter blogs by language_id and status
        $coupons = Coupon::with('language')
            ->where('language_id', $language->id)
            ->orderBy('created_at', 'desc')
            ->whereNotNull('code')
            ->where('status', 1)
            ->paginate(10);

            return view('front-end.coupon', compact('coupons'));
    }
    public function deal(Request $request, $lang = 'en')
    {
        app()->setLocale($lang);

        $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });

        $activeCategory = $request->input('category');
        $activeStore    = $request->input('store');

        /* ---------- Main query ---------- */
        $query = Coupon::with(['language', 'stores.category'])
            ->where('language_id', $language->id)
            ->whereNull('code')
            ->orderBy('created_at', 'desc');

        if ($activeCategory) {
            $query->whereHas('stores.category', function ($q) use ($activeCategory) {
                $q->where('slug', $activeCategory);
            });
        }

        if ($activeStore) {
            $query->whereHas('stores', function ($q) use ($activeStore) {
                $q->where('slug', $activeStore);
            });
        }

        $coupons = $query->paginate(10)->withQueryString();

        /* ---------- Category counts (single query) ---------- */
        $dealsPerCategory = Coupon::query()
            ->join('stores', 'coupons.store_id', '=', 'stores.id')
            ->where('coupons.language_id', $language->id)
            ->whereNull('coupons.code')
            ->whereNotNull('stores.category_id')
            ->selectRaw('stores.category_id as category_id, COUNT(*) as total')
            ->groupBy('stores.category_id')
            ->pluck('total', 'category_id');

        $categories = Category::whereIn('id', $dealsPerCategory->keys())
            ->where('status', 1)
            ->orderBy('name')
            ->get()
            ->map(function ($cat) use ($dealsPerCategory) {
                $cat->deals_count = (int) ($dealsPerCategory[$cat->id] ?? 0);
                return $cat;
            });

        /* ---------- Store counts (single query, top 50) ---------- */
        $dealsPerStore = Coupon::query()
            ->where('language_id', $language->id)
            ->whereNull('code')
            ->whereNotNull('store_id')
            ->selectRaw('store_id, COUNT(*) as total')
            ->groupBy('store_id')
            ->orderByDesc('total')
            ->limit(50)
            ->pluck('total', 'store_id');

        $stores = Store::whereIn('id', $dealsPerStore->keys())
            ->orderBy('name')
            ->get()
            ->map(function ($store) use ($dealsPerStore) {
                $store->deals_count = (int) ($dealsPerStore[$store->id] ?? 0);
                return $store;
            });

        $activeCategoryModel = $activeCategory ? $categories->firstWhere('slug', $activeCategory) : null;
        $activeStoreModel    = $activeStore    ? $stores->firstWhere('slug', $activeStore)        : null;

        $totalDeals = Coupon::where('language_id', $language->id)
            ->whereNull('code')
            ->count();

        return view('front-end.deal', compact(
            'coupons',
            'categories',
            'stores',
            'activeCategory',
            'activeStore',
            'activeCategoryModel',
            'activeStoreModel',
            'totalDeals'
        ));
    }

     public function coupon_detail($slug, $lang = 'en')
    {
        app()->setLocale($lang);

        // Fetch the language, or default to English
        $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });

        // Fetch the blog by slug and language_id
        $coupon = Coupon::with('language')
            ->where('slug', $slug)
            ->where('language_id', $language->id)
            ->firstOr(function () {
                abort(404, 'Blog not found');
            });
        $relatedcoupon = Blog::where('store_id', $coupon->store_id)
            ->where('id', '!=', $coupon->id)
            ->where('language_id', $language->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        return view('front-end.coupon_detail', compact('coupon', 'relatedcoupon'));
    }
    public function contributors($lang = 'en')
    {
        app()->setLocale($lang);

        // Fetch the language, or default to English
        $language = Language::where('code', $lang)->firstOr(function () {
            abort(404, 'Language not found');
        });

        // Filter blogs by language_id and status
        $contributors = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

            return view('front-end.contributors', compact('contributors'));
    }

}