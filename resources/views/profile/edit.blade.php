<x-app-layout>
    <x-slot name="header">Profile</x-slot>

    <div class="row g-4">

        {{-- Left column: avatar card --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <img src="{{ $user->avatar_url }}"
                         alt="{{ $user->name }}"
                         class="rounded-circle border mb-3"
                         style="width:120px;height:120px;object-fit:cover;">

                    <h5 class="mb-0">{{ $user->name }}</h5>
                    <p class="text-muted small mb-2">{{ $user->email }}</p>

                    @if ($user->role)
                        <span class="badge bg-primary text-uppercase">{{ $user->role }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right column: forms --}}
        <div class="col-lg-8">

            {{-- ✅ Profile info + avatar --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Profile Information</h5>
                    <small class="text-muted">Update your name, email, and avatar.</small>
                </div>
                <div class="card-body">

                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}"
                          enctype="multipart/form-data" class="row g-3">
                        @csrf
                        @method('patch')

                        {{-- Avatar upload --}}
                        <div class="col-12">
                            <label for="avatar" class="form-label">Avatar</label>
                            <div class="d-flex align-items-center gap-3">
                                <img id="avatar-preview"
                                     src="{{ $user->avatar_url }}"
                                     alt="{{ $user->name }}"
                                     class="rounded-circle border"
                                     style="width:64px;height:64px;object-fit:cover;">
                                <div class="flex-grow-1">
                                    <input type="file"
                                           id="avatar"
                                           name="avatar"
                                           accept="image/png,image/jpeg,image/jpg,image/gif,image/webp"
                                           class="form-control @error('avatar') is-invalid @enderror">
                                    <div class="form-text">PNG, JPG, GIF or WEBP · max 2MB.</div>
                                    @error('avatar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required
                                   autofocus
                                   autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required
                                   autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="alert alert-warning small mt-2 mb-0">
                                    Your email is unverified.
                                    <button form="send-verification"
                                            class="btn btn-link p-0 align-baseline">
                                        Re-send verification link
                                    </button>

                                    @if (session('status') === 'verification-link-sent')
                                        <div class="text-success mt-1">
                                            A new verification link has been sent.
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="col-12 d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Save
                            </button>

                            @if (session('status') === 'profile-updated')
                                <span class="text-success small js-saved">Saved.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- ✅ Update password --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Update Password</h5>
                    <small class="text-muted">Use a long, random password to stay secure.</small>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}" class="row g-3">
                        @csrf
                        @method('put')

                        <div class="col-12">
                            <label for="update_password_current_password" class="form-label">Current Password</label>
                            <input type="password"
                                   id="update_password_current_password"
                                   name="current_password"
                                   class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                                   autocomplete="current-password">
                            @if ($errors->updatePassword->has('current_password'))
                                <div class="invalid-feedback">
                                    {{ $errors->updatePassword->first('current_password') }}
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="update_password_password" class="form-label">New Password</label>
                            <input type="password"
                                   id="update_password_password"
                                   name="password"
                                   class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                                   autocomplete="new-password">
                            @if ($errors->updatePassword->has('password'))
                                <div class="invalid-feedback">
                                    {{ $errors->updatePassword->first('password') }}
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="update_password_password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password"
                                   id="update_password_password_confirmation"
                                   name="password_confirmation"
                                   class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                                   autocomplete="new-password">
                            @if ($errors->updatePassword->has('password_confirmation'))
                                <div class="invalid-feedback">
                                    {{ $errors->updatePassword->first('password_confirmation') }}
                                </div>
                            @endif
                        </div>

                        <div class="col-12 d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-key me-1"></i> Update Password
                            </button>

                            @if (session('status') === 'password-updated')
                                <span class="text-success small js-saved">Saved.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- ✅ Delete account --}}
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Delete Account
                    </h5>
                    <small class="text-muted">
                        Once deleted, all resources and data will be permanently removed.
                    </small>
                </div>
                <div class="card-body">
                    <button type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmUserDeletionModal">
                        <i class="bi bi-trash me-1"></i> Delete Account
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Delete modal — Bootstrap, no Alpine --}}
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h5 class="modal-title">Delete Account?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-3">
                        All of your resources and data will be permanently deleted.
                        Please enter your password to confirm.
                    </p>

                    <label for="delete_password" class="form-label">Password</label>
                    <input type="password"
                           id="delete_password"
                           name="password"
                           class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                           autocomplete="current-password">
                    @if ($errors->userDeletion->has('password'))
                        <div class="invalid-feedback">
                            {{ $errors->userDeletion->first('password') }}
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Account</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Reopen the delete modal if password validation failed --}}
    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('confirmUserDeletionModal')).show();
            });
        </script>
    @endif

    {{-- Auto-hide "Saved." --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-saved').forEach(function (el) {
                setTimeout(function () {
                    el.style.transition = 'opacity .3s';
                    el.style.opacity = '0';
                    setTimeout(function () { el.remove(); }, 300);
                }, 2000);
            });

            // Live avatar preview
            document.getElementById('avatar')?.addEventListener('change', function (e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;
                const preview = document.getElementById('avatar-preview');
                if (preview) preview.src = URL.createObjectURL(file);
            });
        });
    </script>
</x-app-layout>