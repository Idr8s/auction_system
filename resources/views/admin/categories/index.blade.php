@extends('layouts.admin')

@section('page-title', 'Categories')

@section('content')
<style>
    .cat-icon-preview {
        width: 42px; height: 42px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: #fff;
    }
    .cat-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .25s, box-shadow .25s;
    }
    .cat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(99,102,241,.15) !important;
    }
    .icon-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 8px;
        max-height: 200px;
        overflow-y: auto;
    }
    .icon-btn {
        width: 40px; height: 40px;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        background: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all .15s;
    }
    .icon-btn:hover, .icon-btn.selected {
        border-color: #6366f1;
        background: #ede9fe;
        color: #6366f1;
    }
    .table thead th {
        background: #f8fafc;
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
    }
    .empty-icon { font-size: 3.5rem; opacity: .2; }
</style>

<div class="container-fluid py-4 px-4">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color:#0f172a;">
                <i class="bi bi-tag-fill me-2" style="color:#6366f1;"></i>Categories
            </h4>
            <p class="text-muted mb-0 small">Manage auction categories and icons</p>
        </div>
        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#createModal" id="addCategoryBtn">
            <i class="bi bi-plus-lg me-1"></i> New Category
        </button>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-tag text-white fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-600">Total</div>
                        <div class="fw-800 fs-4">{{ $categories->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#10b981,#059669);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-check-circle text-white fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-600">Active</div>
                        <div class="fw-800 fs-4">{{ $categories->where('status','active')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#64748b,#475569);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-dash-circle text-white fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-600">Inactive</div>
                        <div class="fw-800 fs-4">{{ $categories->where('status','inactive')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-hammer text-white fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-600">Total Auctions</div>
                        <div class="fw-800 fs-4">{{ $categories->sum('auctions_count') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Categories Table --}}
    <div class="card shadow-sm" style="border-radius:16px;border:none;">
        <div class="card-body p-0">
            @if($categories->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-tag empty-icon d-block mb-3"></i>
                    <p class="fw-600 fs-5 mb-1">No categories yet</p>
                    <p class="small mb-3">Create your first category to organize auctions.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="bi bi-plus-lg me-1"></i> Create Category
                    </button>
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4" style="width:56px;">Icon</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Auctions</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td class="px-4">
                                <div class="cat-icon-preview">
                                    <i class="bi {{ $category->icon ?? 'bi-tag' }}"></i>
                                </div>
                            </td>
                            <td>
                                <div class="fw-700" style="color:#0f172a;">{{ $category->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">slug: {{ $category->slug }}</div>
                            </td>
                            <td>
                                <span class="text-muted small" style="max-width:220px;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $category->description ?: '—' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2" style="background:#ede9fe;color:#6366f1;font-weight:700;">
                                    {{ number_format($category->auctions_count) }}
                                </span>
                            </td>
                            <td>
                                @if($category->status === 'active')
                                    <span class="badge" style="background:#d1fae5;color:#065f46;border-radius:6px;font-size:.75rem;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge" style="background:#f1f5f9;color:#475569;border-radius:6px;font-size:.75rem;">
                                        <i class="bi bi-dash-circle me-1"></i>Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted small">{{ $category->created_at->format('M d, Y') }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary me-1 btn-edit"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-description="{{ $category->description }}"
                                    data-icon="{{ $category->icon ?? 'bi-tag' }}"
                                    data-status="{{ $category->status }}"
                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                    style="border-radius:8px;font-size:.8rem;">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </button>
                                @if($category->auctions_count == 0)
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete category \'{{ $category->name }}\'? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;font-size:.8rem;">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </form>
                                @else
                                <button class="btn btn-sm btn-outline-secondary disabled" style="border-radius:8px;font-size:.8rem;" title="Cannot delete: has auctions">
                                    <i class="bi bi-lock me-1"></i>Locked
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Create Modal ── --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#0f172a,#1e293b);border:none;">
                <h5 class="modal-title text-white fw-700"><i class="bi bi-plus-circle me-2"></i>New Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Electronics" required maxlength="100" id="createNameInput">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Short description (optional)" maxlength="500"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600">Icon <span class="text-muted small fw-400">(Bootstrap Icons class)</span></label>
                            <input type="hidden" name="icon" id="createIconInput" value="bi-tag">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div id="createIconPreview" class="cat-icon-preview">
                                    <i class="bi bi-tag" id="createIconPreviewIcon"></i>
                                </div>
                                <input type="text" id="createIconSearch" class="form-control" placeholder="Filter icons..." style="max-width:200px;">
                                <span class="text-muted small">or select below</span>
                            </div>
                            <div class="icon-grid" id="createIconGrid">
                                @php
                                $icons = ['bi-tag','bi-laptop','bi-phone','bi-car-front','bi-house','bi-watch','bi-camera','bi-book','bi-music-note','bi-controller','bi-basket','bi-gem','bi-bicycle','bi-tools','bi-brush','bi-palette','bi-headphones','bi-tv','bi-printer','bi-hdd','bi-cpu','bi-keyboard','bi-mouse','bi-display','bi-earbuds','bi-cassette','bi-vinyl','bi-film','bi-trophy','bi-soccer','bi-ticket','bi-airplane','bi-ship','bi-train-front','bi-cart','bi-gift','bi-star','bi-heart','bi-flower1','bi-tree','bi-sun','bi-moon','bi-lightning','bi-fire','bi-snowflake','bi-droplet','bi-shield','bi-lock','bi-key','bi-bell','bi-chat-dots','bi-envelope','bi-globe','bi-map','bi-pin-map'];
                                @endphp
                                @foreach($icons as $icon)
                                <button type="button" class="icon-btn" data-icon="{{ $icon }}" data-target="create" title="{{ $icon }}">
                                    <i class="bi {{ $icon }}"></i>
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-plus-lg me-1"></i>Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── Edit Modal ── --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1e293b,#334155);border:none;">
                <h5 class="modal-title text-white fw-700"><i class="bi bi-pencil-square me-2"></i>Edit Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="editForm">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" id="editNameInput" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" id="editStatusInput" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600">Description</label>
                            <textarea name="description" class="form-control" id="editDescInput" rows="2" maxlength="500"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600">Icon</label>
                            <input type="hidden" name="icon" id="editIconInput" value="bi-tag">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div id="editIconPreview" class="cat-icon-preview">
                                    <i class="bi bi-tag" id="editIconPreviewIcon"></i>
                                </div>
                                <input type="text" id="editIconSearch" class="form-control" placeholder="Filter icons..." style="max-width:200px;">
                            </div>
                            <div class="icon-grid" id="editIconGrid">
                                @foreach($icons as $icon)
                                <button type="button" class="icon-btn" data-icon="{{ $icon }}" data-target="edit" title="{{ $icon }}">
                                    <i class="bi {{ $icon }}"></i>
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Icon picker logic ──
    function setIcon(target, icon) {
        if (target === 'create') {
            document.getElementById('createIconInput').value = icon;
            document.getElementById('createIconPreviewIcon').className = 'bi ' + icon;
            document.querySelectorAll('#createIconGrid .icon-btn').forEach(b => b.classList.toggle('selected', b.dataset.icon === icon));
        } else {
            document.getElementById('editIconInput').value = icon;
            document.getElementById('editIconPreviewIcon').className = 'bi ' + icon;
            document.querySelectorAll('#editIconGrid .icon-btn').forEach(b => b.classList.toggle('selected', b.dataset.icon === icon));
        }
    }

    document.querySelectorAll('.icon-btn').forEach(btn => {
        btn.addEventListener('click', () => setIcon(btn.dataset.target, btn.dataset.icon));
    });

    // Icon search filter
    function filterIcons(gridId, query) {
        document.querySelectorAll('#' + gridId + ' .icon-btn').forEach(btn => {
            btn.style.display = btn.dataset.icon.includes(query.toLowerCase()) ? '' : 'none';
        });
    }
    document.getElementById('createIconSearch').addEventListener('input', e => filterIcons('createIconGrid', e.target.value));
    document.getElementById('editIconSearch').addEventListener('input', e => filterIcons('editIconGrid', e.target.value));

    // ── Edit modal populate ──
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const name = this.dataset.name;
            const desc = this.dataset.description;
            const icon = this.dataset.icon;
            const status = this.dataset.status;

            document.getElementById('editForm').action = '/admin/categories/' + id;
            document.getElementById('editNameInput').value = name;
            document.getElementById('editDescInput').value  = desc || '';
            document.getElementById('editStatusInput').value = status;
            setIcon('edit', icon || 'bi-tag');
        });
    });

    // Pre-select icon on create modal
    setIcon('create', 'bi-tag');
});
</script>
@endpush
