{{-- Single notification item --}}
@if($notification)
<li>
    <a class="dropdown-item" href="{{ $notification->data['url'] ?? '#' }}">
        <div class="d-flex">
            <div class="flex-shrink-0">
                <i class="bi bi-info-circle text-primary"></i>
            </div>
            <div class="flex-grow-1 ms-3">
                <p class="mb-0 small">{{ $notification->data['message'] ?? 'Notification' }}</p>
                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
            </div>
        </div>
    </a>
</li>
@endif

{{-- OR notification list --}}
@if($notifications)
    @forelse($notifications as $notification)
    <li>
        <a class="dropdown-item" href="{{ $notification->data['url'] ?? '#' }}">
            <div class="d-flex">
                <div class="flex-shrink-0">
                    <i class="bi bi-info-circle text-primary"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                    <p class="mb-0 small">{{ $notification->data['message'] ?? 'Notification' }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
            </div>
        </a>
    </li>
    @empty
    <li><a class="dropdown-item text-center" href="#">No notifications</a></li>
    @endforelse
@endif