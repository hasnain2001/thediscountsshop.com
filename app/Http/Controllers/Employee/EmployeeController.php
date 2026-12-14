<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Language;
use App\Models\Network;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        // -------------------------------------------------------------
        // Counts only — no full-table loads.
        //
        // If employees should see EVERYTHING (admin-like), drop the
        // ->where('user_id', $userId) clauses below.
        // -------------------------------------------------------------

        $stats = [
            'stores'     => Store::where('user_id', $userId)->count(),
            'coupons'    => Coupon::where('user_id', $userId)->count(),
            'blogs'      => Blog::where('user_id', $userId)->count(),
            'categories' => Category::count(),   // shared lookup table
            'languages'  => Language::count(),   // shared lookup table
            'networks'   => Network::count(),    // shared lookup table
        ];

        // Today's additions (scoped to the employee's own content)
        $today = [
            'stores'  => Store::where('user_id', $userId)
                ->whereDate('created_at', today())
                ->count(),
            'coupons' => Coupon::where('user_id', $userId)
                ->whereDate('created_at', today())
                ->count(),
        ];

        // Recent rows — limited + eager-loaded
        $recentStores = Store::with(['category', 'language'])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $recentCoupons = Coupon::with('stores')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // Languages with store counts (across the whole platform —
        // useful reference even for employees)
        $languages = Language::withCount('stores')
            ->orderByDesc('stores_count')
            ->take(6)
            ->get();

        $networks = Network::orderBy('name')->take(6)->get();

        return view('employee.dashboard', compact(
            'stats',
            'today',
            'recentStores',
            'recentCoupons',
            'languages',
            'networks',
        ));
    }
}