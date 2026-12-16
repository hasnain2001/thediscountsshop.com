@extends('admin.layouts.master')
@section('title', 'Store List')
@section('no-global-autocomplete', 'true')

@section('content')
<div class="row ">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <!-- ===== Header ===== -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h4 class="header-title mb-1">
                            <i class="mdi mdi-storefront-outline me-1 text-primary"></i>
                            Store Management
                        </h4>
                        <p class="text-muted mb-0">View, edit, search and filter your stores — fast.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('admin.store.create') }}" class="btn btn-primary">
                            <i class="mdi mdi-plus-circle-outline me-1"></i> Add New Store
                        </a>
                        <a href="{{ route('admin.coupon.create') }}" class="btn btn-warning">
                            <i class="mdi mdi-tag-plus-outline me-1"></i> Add New Coupon
                        </a>
                    </div>
                </div>

                <!-- ===== Alerts ===== -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-check-circle-outline me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-alert-circle-outline me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- ===== Stats strip ===== -->
                <div class="row g-3 mb-4" id="statsStrip">
                    <div class="col-6 col-md-3">
                        <div class="stat-card stat-card-total">
                            <div class="stat-icon"><i class="mdi mdi-storefront-outline"></i></div>
                            <div class="stat-body">
                                <div class="stat-label">Total Stores</div>
                                <div class="stat-value" id="statTotal">—</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card stat-card-active">
                            <div class="stat-icon"><i class="mdi mdi-check-circle-outline"></i></div>
                            <div class="stat-body">
                                <div class="stat-label">Active</div>
                                <div class="stat-value" id="statActive">—</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card stat-card-inactive">
                            <div class="stat-icon"><i class="mdi mdi-close-circle-outline"></i></div>
                            <div class="stat-body">
                                <div class="stat-label">Inactive</div>
                                <div class="stat-value" id="statInactive">—</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card stat-card-langs">
                            <div class="stat-icon"><i class="mdi mdi-translate"></i></div>
                            <div class="stat-body">
                                <div class="stat-label">Languages</div>
                                <div class="stat-value" id="statLanguages">{{ $languages->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== Filter bar ===== -->
                <div class="filter-bar mb-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold mb-1" for="storeSearchInput">Search</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="mdi mdi-magnify text-muted"></i>
                                </span>
                                <input type="text" id="storeSearchInput"
                                       class="form-control border-start-0 ps-0"
                                       placeholder="Search stores, slug, category, network, language..."
                                       autocomplete="off" aria-label="Search stores">
                                <button class="btn btn-outline-secondary" type="button"
                                        id="clearSearch" title="Clear search">
                                    <i class="mdi mdi-close"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1" for="languageSelect">Language</label>
                            <select class="form-select text-capitalize" id="languageSelect">
                                <option value="">All Languages</option>
                                @foreach($languages as $language)
                                    <option value="{{ $language->id }}"
                                        {{ $selectedLanguage == $language->id ? 'selected' : '' }}>
                                        {{ $language->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold mb-1" for="perPageSelect">Per Page</label>
                            <select class="form-select" id="perPageSelect">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-primary w-100" id="refreshBtn" title="Refresh">
                                <i class="mdi mdi-refresh me-1"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bulk delete form (fallback) -->
                <form id="deleteForm" action="{{ route('admin.store.deleteSelected') }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>

                <!-- ===== Table ===== -->
                <div class="table-responsive">
                    <table id="storesTable" class="table table-hover align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th width="40" class="text-center">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th width="50" class="text-center">#</th>
                                <th width="80" class="text-center sortable" data-sort="id">
                                    ID <span class="sort-indicator"></span>
                                </th>
                                <th class="sortable" data-sort="name">
                                    Store Info <span class="sort-indicator"></span>
                                </th>
                                <th width="140" class="sortable" data-sort="category">
                                    Category <span class="sort-indicator"></span>
                                </th>
                                <th width="140" class="sortable" data-sort="network">
                                    Network <span class="sort-indicator"></span>
                                </th>
                                <th width="130" class="sortable" data-sort="language">
                                    Language <span class="sort-indicator"></span>
                                </th>
                                <th width="110" class="text-center sortable" data-sort="status">
                                    Status <span class="sort-indicator"></span>
                                </th>
                                <th width="170" class="sortable" data-sort="created_at">
                                    Timeline <span class="sort-indicator"></span>
                                </th>
                                <th width="150" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="storeList"></tbody>
                    </table>
                </div>

                <!-- ===== Footer: meta + pagination ===== -->
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                    <div class="text-muted small" id="metaInfo"></div>
                    <nav id="paginationContainer"></nav>
                </div>

                <!-- ===== Bulk actions ===== -->
                <div class="bulk-bar mt-3" id="bulkActions" style="display:none;">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                            <i class="mdi mdi-checkbox-multiple-marked-outline me-1"></i>
                            <span id="selectedCount">0</span> selected
                        </span>
                        <button id="deleteSelected" class="btn btn-danger btn-sm">
                            <i class="mdi mdi-delete me-1"></i> Delete Selected
                        </button>
                        <button id="clearSelection" class="btn btn-outline-secondary btn-sm">
                            <i class="mdi mdi-close me-1"></i> Clear
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    // =====================================================================
    // CONFIG
    // =====================================================================
    const CSRF     = @json(csrf_token());
    const ROUTES   = {
        index:   @json(route('admin.store.index')),
        destroy: @json(route('admin.store.destroy', ['store' => '__ID__'])),
    };
    const NO_IMAGE = @json(asset('assets/img/no-image-found.png'));

    // =====================================================================
    // STATE
    // =====================================================================
    const state = {
        search:     '',
        languageId: @json($selectedLanguage ?? ''),
        sortBy:     'created_at',
        sortDir:    'desc',
        page:       1,
        perPage:    10,
        abortCtrl:  null,
        hasLoaded:  false,
    };

    const $tbody = $('#storeList');

    // =====================================================================
    // HYDRATE FROM URL
    // =====================================================================
    (function hydrateFromUrl() {
        const p = new URLSearchParams(window.location.search);
        state.search     = p.get('search') || '';
        state.languageId = p.get('language_id') || state.languageId;
        state.sortBy     = p.get('sort_by') || state.sortBy;
        state.sortDir    = (p.get('sort_dir') || state.sortDir).toLowerCase();
        state.page       = parseInt(p.get('page'), 10) || 1;
        state.perPage    = parseInt(p.get('per_page'), 10) || 10;

        $('#storeSearchInput').val(state.search);
        $('#languageSelect').val(state.languageId);
        $('#perPageSelect').val(state.perPage);
    })();

    // =====================================================================
    // HELPERS
    // =====================================================================
    function escapeHtml(s) {
        if (s === null || s === undefined) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function syncUrl() {
        const p = new URLSearchParams();
        if (state.search)                  p.set('search', state.search);
        if (state.languageId)              p.set('language_id', state.languageId);
        if (state.sortBy !== 'created_at') p.set('sort_by', state.sortBy);
        if (state.sortDir !== 'desc')      p.set('sort_dir', state.sortDir);
        if (state.page > 1)                p.set('page', state.page);
        if (state.perPage !== 10)          p.set('per_page', state.perPage);
        const qs  = p.toString();
        const url = window.location.pathname + (qs ? '?' + qs : '');
        window.history.replaceState({}, '', url);
    }

    function showSkeleton() {
        let rows = '';
        for (let i = 0; i < Math.min(state.perPage, 10); i++) {
            rows += `<tr class="skeleton-row"><td colspan="10"><div class="skeleton-bar"></div></td></tr>`;
        }
        $tbody.html(rows);
    }

    function renderEmpty(msg) {
        $tbody.html(`
            <tr>
                <td colspan="10" class="text-center py-5">
                    <div class="text-muted">
                        <i class="mdi mdi-store-off mdi-48px d-block mb-2"></i>
                        <h6 class="mb-1">${escapeHtml(msg)}</h6>
                        <small>Try adjusting your search or filters.</small>
                    </div>
                </td>
            </tr>
        `);
    }

    function renderError(message) {
        $tbody.html(`
            <tr>
                <td colspan="10" class="text-center py-5 text-danger">
                    <i class="mdi mdi-alert-circle-outline mdi-36px d-block mb-2"></i>
                    <h6>${escapeHtml(message || 'Failed to load stores.')}</h6>
                    <button class="btn btn-sm btn-outline-danger mt-2" id="retryBtn">
                        <i class="mdi mdi-refresh me-1"></i> Retry
                    </button>
                </td>
            </tr>
        `);
    }

    // =====================================================================
    // ROW RENDERER
    // =====================================================================
    function renderRow(store, globalIndex) {
        const img  = store.image_url || NO_IMAGE;
        const name = escapeHtml(store.name);
        const slug = escapeHtml(store.slug);

        const user = store.user_name
            ? `<small class="text-primary"><i class="mdi mdi-account-outline me-1"></i>By ${escapeHtml(store.user_name)}</small>`
            : '';

        const cat = store.category_name
            ? `<span class="pill pill-category"><i class="mdi mdi-tag-outline me-1"></i>${escapeHtml(store.category_name)}</span>`
            : `<span class="pill pill-empty">N/A</span>`;

        const net = store.network_name
            ? `<span class="pill pill-network"><i class="mdi mdi-server-network me-1"></i>${escapeHtml(store.network_name)}</span>`
            : `<span class="pill pill-empty">N/A</span>`;

        const lang = store.language_name
            ? `<span class="pill pill-language"><i class="mdi mdi-translate me-1"></i>${escapeHtml(store.language_name)}</span>`
            : `<span class="pill pill-empty">N/A</span>`;

        const status = store.status
            ? `<span class="status-badge status-active"><span class="status-dot"></span>Active</span>`
            : `<span class="status-badge status-inactive"><span class="status-dot"></span>Inactive</span>`;

        const updatedBy = store.updated_by_name
            ? `<small class="text-info d-block"><i class="mdi mdi-account-edit me-1"></i>${escapeHtml(store.updated_by_name)}</small>`
            : '';

        return `
            <tr id="store-row-${store.id}">
                <td class="text-center">
                    <input type="checkbox" class="form-check-input select-checkbox" name="selected[]" value="${store.id}">
                </td>
                <td class="text-center"><small class="text-muted">${globalIndex}</small></td>
                <td class="text-center"><small class="fw-bold text-primary">#${store.id}</small></td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="me-3 position-relative">
                            <img src="${escapeHtml(img)}" alt="${name}"
                                 class="store-avatar" width="52" height="52" loading="lazy"
                                 onerror="this.onerror=null;this.src='${NO_IMAGE}'">
                        </div>
                        <div class="min-w-0">
                            <h6 class="mb-1 store-name fw-semibold text-truncate">${name}</h6>
                            <small class="text-muted d-block text-truncate">
                                <i class="mdi mdi-link-variant me-1"></i>${slug}
                            </small>
                            ${user}
                        </div>
                    </div>
                </td>
                <td>${cat}</td>
                <td>${net}</td>
                <td>${lang}</td>
                <td class="text-center">${status}</td>
                <td>
                    <div class="timeline-info">
                        <small class="text-muted d-block"><i class="mdi mdi-calendar-plus me-1"></i>${escapeHtml(store.created_at || '')}</small>
                        ${updatedBy}
                        <small class="text-muted d-block"><i class="mdi mdi-calendar-refresh me-1"></i>${escapeHtml(store.updated_at || '')}</small>
                    </div>
                </td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm action-group" role="group">
                        <a href="${escapeHtml(store.urls.edit)}"
                           class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Edit Store">
                            <i class="mdi mdi-pencil-outline"></i>
                        </a>
                        <a href="${escapeHtml(store.urls.show)}"
                           class="btn btn-outline-success" data-bs-toggle="tooltip" title="View Coupons">
                            <i class="mdi mdi-tag-multiple-outline"></i>
                        </a>
                        <a href="${escapeHtml(store.urls.front)}" target="_blank"
                           class="btn btn-outline-info" data-bs-toggle="tooltip" title="Preview Store">
                            <i class="mdi mdi-eye-outline"></i>
                        </a>
                        <button type="button" class="btn btn-outline-danger delete-store-btn"
                                data-id="${store.id}" data-name="${name}"
                                data-bs-toggle="tooltip" title="Delete Store">
                            <i class="mdi mdi-trash-can-outline"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }

    // =====================================================================
    // PAGINATION
    // =====================================================================
    function buildPageNumbers(current, total) {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        if (current <= 3) return [1, 2, 3, 4, '...', total];
        if (current >= total - 2) return [1, '...', total - 3, total - 2, total - 1, total];
        return [1, '...', current - 1, current, current + 1, '...', total];
    }

    function renderPagination(meta) {
        const $nav = $('#paginationContainer');
        if (meta.last_page <= 1) { $nav.empty(); return; }

        const pages = buildPageNumbers(meta.current_page, meta.last_page);
        let html = '<ul class="pagination pagination-sm mb-0">';
        html += `<li class="page-item ${meta.current_page === 1 ? 'disabled' : ''}">
            <button class="page-link page-btn" data-page="${meta.current_page - 1}">
                <i class="mdi mdi-chevron-left"></i>
            </button>
        </li>`;
        pages.forEach(p => {
            if (p === '...') {
                html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
            } else {
                html += `<li class="page-item ${p === meta.current_page ? 'active' : ''}">
                    <button class="page-link page-btn" data-page="${p}">${p}</button>
                </li>`;
            }
        });
        html += `<li class="page-item ${meta.current_page === meta.last_page ? 'disabled' : ''}">
            <button class="page-link page-btn" data-page="${meta.current_page + 1}">
                <i class="mdi mdi-chevron-right"></i>
            </button>
        </li>`;
        html += '</ul>';
        $nav.html(html);
    }

    function renderMeta(meta) {
        if (meta.total === 0) {
            $('#metaInfo').text('No stores found');
            return;
        }
        $('#metaInfo').html(
            `Showing <strong>${meta.from}</strong>–<strong>${meta.to}</strong> of <strong>${meta.total}</strong> stores`
        );
    }

    function renderSortIndicators() {
        $('th.sortable').removeClass('sorted-asc sorted-desc').find('.sort-indicator').html('');
        const $active = $(`th.sortable[data-sort="${state.sortBy}"]`);
        $active.addClass(state.sortDir === 'asc' ? 'sorted-asc' : 'sorted-desc');
        $active.find('.sort-indicator').html(
            state.sortDir === 'asc'
                ? '<i class="mdi mdi-arrow-up"></i>'
                : '<i class="mdi mdi-arrow-down"></i>'
        );
    }

    function initTooltips() {
        document.querySelectorAll('#storeList [data-bs-toggle="tooltip"]').forEach(el => {
            const existing = bootstrap.Tooltip.getInstance(el);
            if (existing) existing.dispose();
            new bootstrap.Tooltip(el);
        });
    }

    // =====================================================================
    // SELECTION
    // =====================================================================
    function updateBulkActions() {
        const visible = $('#storeList .select-checkbox');
        const checked = visible.filter(':checked').length;
        const $all    = $('#selectAll');

        $all.prop('checked', visible.length > 0 && checked === visible.length);
        $all.prop('indeterminate', checked > 0 && checked < visible.length);

        if (checked > 0) {
            $('#selectedCount').text(checked);
            $('#bulkActions').stop(true, true).fadeIn(200);
        } else {
            $('#bulkActions').stop(true, true).fadeOut(200);
        }
    }

    function resetSelection() {
        $('#storeList .select-checkbox').prop('checked', false);
        $('#selectAll').prop('checked', false).prop('indeterminate', false);
        updateBulkActions();
    }

    // =====================================================================
    // MAIN LOADER — AbortController prevents search being swallowed
    // =====================================================================
    async function loadStores() {
        if (state.abortCtrl) state.abortCtrl.abort();
        state.abortCtrl = new AbortController();

        if (!state.hasLoaded) {
            showSkeleton();
        } else {
            $('#storesTable').addClass('is-loading');
        }

        const params = new URLSearchParams();
        if (state.search)     params.set('search', state.search);
        if (state.languageId) params.set('language_id', state.languageId);
        params.set('sort_by',  state.sortBy);
        params.set('sort_dir', state.sortDir);
        params.set('page',     state.page);
        params.set('per_page', state.perPage);

        try {
            const res = await fetch(`${ROUTES.index}?${params.toString()}`, {
                signal: state.abortCtrl.signal,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            const json = await res.json();
            const meta = json.meta;

            const lastPage = Math.max(1, meta.last_page);
            if (state.page > lastPage) {
                state.page = lastPage;
                return loadStores();
            }

            if (!json.data || json.data.length === 0) {
                renderEmpty('No stores found');
            } else {
                const startIndex = (meta.current_page - 1) * meta.per_page;
                $tbody.html(json.data.map((store, i) =>
                    renderRow(store, startIndex + i + 1)
                ).join(''));
            }

            renderMeta(meta);
            renderPagination(meta);
            renderSortIndicators();
            resetSelection();
            initTooltips();
            syncUrl();
            updateStats(meta);

            state.hasLoaded = true;

        } catch (err) {
            if (err.name === 'AbortError') return;
            console.error('[loadStores] error:', err);
            renderError('Failed to load stores. Please try again.');
        } finally {
            $('#storesTable').removeClass('is-loading');
        }
    }

    function updateStats(meta) {
        $('#statTotal').text(meta.total);
        const rows   = $('#storeList tr');
        const active = rows.find('.status-active').length;
        const inact  = rows.find('.status-inactive').length;
        $('#statActive').text(active);
        $('#statInactive').text(inact);
    }

    // =====================================================================
    // EVENT LISTENERS
    // =====================================================================

    // ---- SEARCH (renamed input + live value read inside timeout) ----
    let searchTimer = null;

    function applySearch(nextValue) {
        const next = (nextValue || '').trim();
        if (next === state.search) return;
        state.search = next;
        state.page   = 1;
        loadStores();
    }

    $('#storeSearchInput')
        .off('input.storeSearch')
        .on('input.storeSearch', function () {
            const raw = this.value;
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => applySearch(raw), 300);
        })
        .off('keydown.storeSearch')
        .on('keydown.storeSearch', function (e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimer);
                applySearch(this.value);
            }
        });

    $('#clearSearch')
        .off('click.storeSearch')
        .on('click.storeSearch', function () {
            $('#storeSearchInput').val('');
            clearTimeout(searchTimer);
            applySearch('');
        });

    // ---- Sort ----
    $(document).on('click', 'th.sortable', function () {
        const col = $(this).data('sort');
        if (state.sortBy === col) {
            state.sortDir = state.sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            state.sortBy  = col;
            state.sortDir = 'asc';
        }
        state.page = 1;
        loadStores();
    });

    // ---- Language ----
    $('#languageSelect').on('change', function () {
        state.languageId = $(this).val();
        state.page       = 1;
        loadStores();
    });

    // ---- Per page ----
    $('#perPageSelect').on('change', function () {
        state.perPage = parseInt($(this).val(), 10) || 10;
        state.page    = 1;
        loadStores();
    });

    // ---- Refresh ----
    $('#refreshBtn').on('click', function () { loadStores(); });

    // ---- Retry ----
    $(document).on('click', '#retryBtn', function () { loadStores(); });

    // ---- Pagination ----
    $(document).on('click', '.page-btn', function () {
        const page = parseInt($(this).data('page'), 10);
        if (!page || page === state.page) return;
        state.page = page;
        loadStores();
    });

    // ---- Selection ----
    $(document).on('change', '#selectAll', function () {
        $('#storeList .select-checkbox').prop('checked', $(this).prop('checked'));
        updateBulkActions();
    });
    $(document).on('change', '.select-checkbox', updateBulkActions);
    $(document).on('click', '#clearSelection', function () { resetSelection(); });

    // ---- Single delete ----
    $(document).on('click', '.delete-store-btn', function (e) {
        e.preventDefault();
        const $btn = $(this);
        const id   = $btn.data('id');
        const name = $btn.data('name') || 'this store';
        const orig = $btn.html();

        Swal.fire({
            title: 'Delete Store?',
            html: `You are about to delete <strong>${escapeHtml(name)}</strong>.<br>This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
        }).then(result => {
            if (!result.isConfirmed) return;

            $btn.html('<i class="mdi mdi-loading mdi-spin"></i>').prop('disabled', true);

            $.ajax({
                url: ROUTES.destroy.replace('__ID__', id),
                type: 'POST',
                data: { _token: CSRF, _method: 'DELETE' },
                success: function (response) {
                    if (response && response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Store has been deleted successfully.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false,
                        });
                        loadStores();
                    } else {
                        throw new Error('Unexpected response');
                    }
                },
                error: function () {
                    $btn.html(orig).prop('disabled', false);
                    Swal.fire('Error!', 'Could not delete store. Please try again.', 'error');
                },
            });
        });
    });

    // ---- Bulk delete ----
    $(document).on('click', '#deleteSelected', function (e) {
        e.preventDefault();
        const $sel  = $('#storeList .select-checkbox:checked');
        const count = $sel.length;

        if (count === 0) {
            Swal.fire('No Selection', 'Please select at least one store.', 'info');
            return;
        }

        const ids = $sel.map(function () { return $(this).val(); }).get();

        Swal.fire({
            title: 'Delete Stores?',
            text: `You are about to delete ${count} store${count > 1 ? 's' : ''}. This cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete them!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
        }).then(result => {
            if (!result.isConfirmed) return;

            const $btn = $('#deleteSelected');
            $btn.html('<i class="mdi mdi-loading mdi-spin"></i> Deleting...').prop('disabled', true);

            const form = $('#deleteForm');
            form.empty();
            form.append(`<input type="hidden" name="_token" value="${CSRF}">`);
            form.append(`<input type="hidden" name="_method" value="DELETE">`);
            form.append(`<input type="hidden" name="selected" value="${ids.join(',')}">`);
            form.submit();
        });
    });

    // =====================================================================
    // BOOT
    // =====================================================================
    loadStores();

})();
</script>
@endpush

@push('styles')
<style>
    .card { border-radius: 14px; box-shadow: 0 6px 20px rgba(0,0,0,.06); border: none; }

    /* Stat cards */
    .stat-card { display:flex; align-items:center; gap:14px; padding:16px 18px; border-radius:12px;
                 background:#fff; border:1px solid #eef0f4; box-shadow:0 2px 6px rgba(0,0,0,.03);
                 transition:transform .15s ease, box-shadow .15s ease; }
    .stat-card:hover { transform:translateY(-2px); box-shadow:0 6px 14px rgba(0,0,0,.06); }
    .stat-icon { width:44px; height:44px; display:flex; align-items:center; justify-content:center;
                 border-radius:10px; font-size:22px; color:#fff; }
    .stat-card-total   .stat-icon { background:linear-gradient(135deg,#667eea,#764ba2); }
    .stat-card-active  .stat-icon { background:linear-gradient(135deg,#10b981,#059669); }
    .stat-card-inactive .stat-icon { background:linear-gradient(135deg,#ef4444,#dc2626); }
    .stat-card-langs   .stat-icon { background:linear-gradient(135deg,#3b82f6,#2563eb); }
    .stat-label { font-size:12px; color:#6b7280; font-weight:500; text-transform:uppercase; letter-spacing:.5px; }
    .stat-value { font-size:22px; font-weight:700; color:#111827; line-height:1.1; }

    /* Filter bar */
    .filter-bar { background:#f8fafc; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }

    /* Table header */
    .table thead th {
        white-space:nowrap; vertical-align:middle; font-weight:600; font-size:.78rem;
        text-transform:uppercase; letter-spacing:.4px;
        background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
        color:#fff; border-bottom:0; padding:14px 12px;
    }
    .table thead th:first-child { border-top-left-radius:10px; }
    .table thead th:last-child  { border-top-right-radius:10px; }
    .table th.sortable { cursor:pointer; user-select:none; transition:background .15s ease; }
    .table th.sortable:hover { background:linear-gradient(135deg,#5a6fd8 0%,#6a4299 100%); }
    .sort-indicator { display:inline-block; margin-left:4px; opacity:.55; }
    .sort-indicator i { font-size:.95rem; }
    th.sorted-asc .sort-indicator,
    th.sorted-desc .sort-indicator { opacity:1; }

    .table td { vertical-align:middle; font-size:.875rem; padding:12px; }
    .table tbody tr { transition:background .15s ease; }
    .table-hover tbody tr:hover { background-color:rgba(102,126,234,.05); }

    /* Store avatar */
    .store-avatar { border-radius:10px; border:2px solid #eef0f4; object-fit:cover;
                    transition:transform .2s ease, border-color .2s ease; background:#fff; }
    .table-hover tbody tr:hover .store-avatar { transform:scale(1.08); border-color:#667eea; }
    .min-w-0 { min-width:0; }

    /* Pills */
    .pill { display:inline-flex; align-items:center; padding:4px 10px; border-radius:999px;
            font-size:.75rem; font-weight:500; white-space:nowrap; }
    .pill-category { background:#e0f2fe; color:#0369a1; }
    .pill-network  { background:#f1f5f9; color:#334155; }
    .pill-language { background:#ede9fe; color:#5b21b6; }
    .pill-empty    { background:#f1f5f9; color:#94a3b8; }

    /* Status */
    .status-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px;
                    border-radius:999px; font-size:.75rem; font-weight:500; white-space:nowrap; }
    .status-dot { width:8px; height:8px; border-radius:50%; display:inline-block; }
    .status-active { background:#dcfce7; color:#166534; }
    .status-active .status-dot  { background:#16a34a; box-shadow:0 0 0 3px rgba(22,163,74,.18); }
    .status-inactive { background:#fee2e2; color:#991b1b; }
    .status-inactive .status-dot { background:#dc2626; box-shadow:0 0 0 3px rgba(220,38,38,.18); }

    /* Action buttons */
    .action-group .btn { border-radius:8px !important; margin:0 2px; padding:6px 10px; transition:all .15s ease; }
    .action-group .btn:hover { transform:translateY(-1px); }

    /* Pagination */
    .pagination .page-link { border-radius:8px; margin:0 2px; border:1px solid #e5e7eb;
                             color:#667eea; min-width:34px; text-align:center; transition:all .15s ease; }
    .pagination .page-link:hover { background:#eef2ff; border-color:#667eea; }
    .pagination .page-item.active .page-link {
        background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
        border-color:#667eea; color:#fff; box-shadow:0 2px 6px rgba(102,126,234,.35);
    }
    .pagination .page-item.disabled .page-link { opacity:.4; }

    /* Bulk bar */
    .bulk-bar { background:#fff7f7; border:1px dashed #fca5a5; border-radius:10px; padding:10px 14px; }

    /* Skeleton */
    .skeleton-bar {
        height:48px; border-radius:8px;
        background:linear-gradient(90deg,#f0f0f0 25%,#f8f8f8 50%,#f0f0f0 75%);
        background-size:200% 100%; animation:skeleton-shimmer 1.2s infinite;
    }
    @keyframes skeleton-shimmer {
        0%   { background-position:200% 0; }
        100% { background-position:-200% 0; }
    }

    #storesTable.is-loading tbody { opacity:.5; pointer-events:none; transition:opacity .15s ease; }

    [data-bs-toggle="tooltip"] { cursor:pointer; }
    .mdi-48px { font-size:48px; }
    .mdi-36px { font-size:36px; }
    .text-truncate { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

    @media (max-width:768px) {
        .stat-card { padding:12px; gap:10px; }
        .stat-icon { width:36px; height:36px; font-size:18px; }
        .stat-value { font-size:18px; }
        .table td { padding:8px; font-size:.8rem; }
        .table thead th { padding:10px 8px; font-size:.7rem; }
    }
</style>
@endpush