@foreach ($stores as $store)
<tr id="store-row-{{ $store->id }}">
    <td class="text-center">
        <input type="checkbox" class="form-check-input select-checkbox" name="selected[]" value="{{ $store->id }}">
    </td>

    <td class="text-center"><small class="text-muted">{{ $loop->iteration }}</small></td>

    <td class="text-center"><small class="fw-bold text-primary">#{{ $store->id }}</small></td>

    <td>
        <div class="d-flex align-items-center">
            <div class="me-3">
                <img src="{{ $store->image_url }}"
                     alt="{{ $store->name }}"
                     class="store-avatar" width="52" height="52" loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('assets/img/no-image-found.png') }}'">
            </div>
            <div class="min-w-0">
                <h6 class="mb-1 store-name fw-semibold text-truncate">{{ $store->name }}</h6>
                <small class="text-muted d-block text-truncate">
                    <i class="mdi mdi-link-variant me-1"></i>{{ $store->slug }}
                </small>
                @if($store->user)
                    <small class="text-primary">
                        <i class="mdi mdi-account-outline me-1"></i>By {{ $store->user->name }}
                    </small>
                @endif
            </div>
        </div>
    </td>

    <td>
        @if($store->category)
            <span class="pill pill-category"><i class="mdi mdi-tag-outline me-1"></i>{{ $store->category->name }}</span>
        @else
            <span class="pill pill-empty">N/A</span>
        @endif
    </td>

    <td>
        @if($store->network)
            <span class="pill pill-network"><i class="mdi mdi-server-network me-1"></i>{{ $store->network->name }}</span>
        @else
            <span class="pill pill-empty">N/A</span>
        @endif
    </td>

    <td>
        @if($store->language)
            <span class="pill pill-language"><i class="mdi mdi-translate me-1"></i>{{ $store->language->name }}</span>
        @else
            <span class="pill pill-empty">N/A</span>
        @endif
    </td>

    <td class="text-center">
        @if($store->status)
            <span class="status-badge status-active"><span class="status-dot"></span>Active</span>
        @else
            <span class="status-badge status-inactive"><span class="status-dot"></span>Inactive</span>
        @endif
    </td>

    <td>
        <div class="timeline-info">
            <small class="text-muted d-block">
                <i class="mdi mdi-calendar-plus me-1"></i>
                {{ $store->created_at?->format('M d, Y') }}
            </small>
            @if ($store->updatedby)
                <small class="text-info d-block">
                    <i class="mdi mdi-account-edit me-1"></i>
                    {{ $store->updatedby->name }}
                </small>
            @endif
            <small class="text-muted d-block">
                <i class="mdi mdi-calendar-refresh me-1"></i>
                {{ $store->updated_at?->format('M d, Y') }}
            </small>
        </div>
    </td>

    <td class="text-center">
        <div class="btn-group btn-group-sm action-group" role="group">
            <a href="{{ route('admin.store.edit', $store->id) }}"
               class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Edit Store">
                <i class="mdi mdi-pencil-outline"></i>
            </a>
            <a href="{{ route('admin.store.show', $store->id) }}"
               class="btn btn-outline-success" data-bs-toggle="tooltip" title="View Coupons">
                <i class="mdi mdi-tag-multiple-outline"></i>
            </a>
            <a href="{{ route('store.detail', $store->slug) }}" target="_blank"
               class="btn btn-outline-info" data-bs-toggle="tooltip" title="Preview Store">
                <i class="mdi mdi-eye-outline"></i>
            </a>
            <button type="button" class="btn btn-outline-danger delete-store-btn"
                    data-id="{{ $store->id }}" data-name="{{ $store->name }}"
                    data-bs-toggle="tooltip" title="Delete Store">
                <i class="mdi mdi-trash-can-outline"></i>
            </button>
        </div>
    </td>
</tr>
@endforeach