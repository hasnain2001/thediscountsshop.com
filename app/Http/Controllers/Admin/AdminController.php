<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Language;
use App\Models\Store;
use App\Models\Coupon;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Network;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /** Shared with User model — keep both in sync. */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'avatar';

    public function dashboard()
    {
        // Aggregates only — no full table loads
        $stats = [
            'stores'      => Store::count(),
            'coupons'     => Coupon::count(),
            'users'       => User::count(),
            'blogs'       => Blog::count(),
            'categories'  => Category::count(),
            'languages'   => Language::count(),
            'networks'    => Network::count(),
            'admins'      => User::where('role', 'admin')->count(),
        ];

        // Today's additions
        $today = [
            'stores'  => Store::whereDate('created_at', today())->count(),
            'coupons' => Coupon::whereDate('created_at', today())->count(),
        ];

        // Recent rows — limit + eager-load only what the view actually shows
        $recentCoupons = Coupon::with('stores')
            ->latest()
            ->take(5)
            ->get();

        $recentStores = Store::with(['category', 'language'])
            ->latest()
            ->take(5)
            ->get();

        // Language breakdown (for the doughnut / pill list)
        $languages = Language::withCount('stores')
            ->orderByDesc('stores_count')
            ->get();

        // Networks — name list
        $networks = Network::orderBy('name')->get();

        return view('admin.dashboard', compact(
            'stats',
            'today',
            'recentCoupons',
            'recentStores',
            'languages',
            'networks',
        ));
    }
    public function settings()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /* ---------------------------------------------
     * USER MANAGEMENT
     * --------------------------------------------- */

    public function index()
    {
        $users = User::all();

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users',
            'role'     => 'required|in:admin,user,employee',
            'password' => 'required|min:8|confirmed',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $avatar = null;

        if ($request->hasFile('avatar')) {
            $avatar = $this->uploadAvatar(
                $request->file('avatar'),
                $validated['name']
            );
        }

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => bcrypt($validated['password']),
            'avatar'   => $avatar,
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,user,employee',
            'password' => 'nullable|min:8|confirmed',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Preserve existing avatar unless a new one is uploaded.
        $newAvatar = $user->avatar;

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar ? basename($user->avatar) : null;

            // Upload FIRST — a failure leaves the row pointing at the
            // still-valid old file rather than a missing one.
            $newAvatar = $this->uploadAvatar(
                $request->file('avatar'),
                $validated['name']
            );

            // Only delete old file if the filename actually changed.
            // Avatars include a timestamp, so this almost always differs.
            if ($oldAvatar && $newAvatar && $oldAvatar !== $newAvatar) {
                $this->deleteAvatar($oldAvatar);
            }
        }

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->role  = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->avatar = $newAvatar;
        $user->save();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Avatar cleanup handled by User::booted() deleting hook.
        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User deleted successfully.');
    }

    /* ------------------------------------------------------------------ */
    /* Avatar helpers                                                      */
    /* ------------------------------------------------------------------ */

    /**
     * Store the avatar on the public disk and return the filename only.
     * Filename = slug(name) + timestamp + extension (e.g. "john-doe-1712345678.png").
     *
     * The timestamp is included so a new upload of the same user produces
     * a distinct filename, avoiding stale browser cache after a re-upload.
     */
    private function uploadAvatar(UploadedFile $file, string $name): string
    {
        $ext = strtolower(
            $file->extension() ?: $file->getClientOriginalExtension() ?: 'png'
        );

        $base = Str::slug($name);
        if ($base === '') {
            $base = 'user_' . Str::random(6);
        }

        $filename = $base . '-' . time() . '.' . $ext;

        Storage::disk(self::DISK)->putFileAs(self::IMAGE_DIR, $file, $filename);

        return $filename;
    }

    private function deleteAvatar(string $filename): void
    {
        $path = self::IMAGE_DIR . '/' . basename($filename);

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}