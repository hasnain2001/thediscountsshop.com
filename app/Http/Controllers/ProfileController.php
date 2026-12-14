<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /** Shared with User model — keep both in sync. */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'avatar';

    public function index()
    {
        return view('profile.index');
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information (including avatar).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user      = $request->user();
        $validated = $request->validated();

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
            // Filenames include a timestamp so this is almost always true.
            if ($oldAvatar && $newAvatar && $oldAvatar !== $newAvatar) {
                $this->deleteAvatar($oldAvatar);
            }
        }

        // Explicit assignment (rather than ->fill()) so we control
        // exactly which columns can be mass-updated from the profile form.
        $user->name   = $validated['name'];
        $user->email  = $validated['email'];
        $user->avatar = $newAvatar;

        // Re-verification only when the email actually changes.
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // Avatar cleanup handled by User::booted() deleting hook.
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /* ------------------------------------------------------------------ */
    /* Avatar helpers                                                      */
    /* ------------------------------------------------------------------ */

    /**
     * Store the avatar on the public disk and return the filename only.
     * Filename = slug(name) + timestamp + extension (e.g. "john-doe-1712345678.png").
     *
     * The timestamp prevents stale browser cache after a re-upload:
     * the URL changes, so the browser fetches the fresh image.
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