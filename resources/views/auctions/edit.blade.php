@extends('layouts.app')

@section('title', 'Edit Auction — ' . $auction->title)

@push('styles')
<style>
    .form-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid var(--border);
        padding: 2rem;
        box-shadow: 0 2px 12px rgba(0,0,0,.05);
    }
    .step-header {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border);
    }
    .step-num {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: .9rem;
        flex-shrink: 0;
    }
    .step-title { font-weight: 700; font-size: 1.05rem; }
    .step-sub   { color: var(--muted); font-size: .82rem; }

    .upload-zone {
        border: 2px dashed var(--border);
        border-radius: 16px;
        padding: 2rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        background: #f8fafc;
    }
    .upload-zone:hover, .upload-zone.drag-over {
        border-color: var(--primary);
        background: rgba(99,102,241,.04);
    }
    .upload-zone i { font-size: 2rem; color: var(--muted); }
    .upload-zone p { color: var(--muted); margin: .4rem 0 0; font-size: .88rem; }

    .existing-imgs { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: .75rem; }
    .existing-img-item { position: relative; }
    .existing-img-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }
    .existing-img-item .badge-existing {
        position: absolute; bottom: 3px; left: 3px;
        background: rgba(16,185,129,.85); color: #fff;
        font-size: .58rem; font-weight: 700;
        padding: .1rem .35rem; border-radius: 4px;
    }

    .preview-grid { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .75rem; }
    .preview-item { position: relative; }
    .preview-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }
    .preview-item .remove-img {
        position: absolute; top: -6px; right: -6px;
        width: 20px; height: 20px;
        background: var(--danger); color: #fff;
        border: none; border-radius: 50%;
        font-size: .7rem; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
    }

    .rejection-banner {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border: 1px solid #fecaca;
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
    }
    .rejection-banner .title { font-weight: 700; color: #991b1b; margin-bottom: .25rem; }
    .rejection-banner .reason { color: #7f1d1d; font-size: .9rem; }

    .page-header-bar {
        background: linear-gradient(135deg, #0f172a, #1e1b4b);
        padding: 2rem 0;
        margin-bottom: 2rem;
    }
    .page-header-bar h1 { font-size: 1.7rem; font-weight: 800; color: #fff; margin: 0; }
    .page-header-bar p  { color: rgba(255,255,255,.6); margin: .25rem 0 0; font-size: .88rem; }

    .form-label { font-weight: 600; font-size: .88rem; margin-bottom: .35rem; }
    .form-control, .form-select { border-radius: 10px; border: 1.5px solid var(--border); font-size: .92rem; padding: .55rem .85rem; }
    .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,.15); }
    .is-invalid { border-color: var(--danger) !important; }
    .invalid-feedback { font-size: .8rem; }
    .input-group-text { border-radius: 10px 0 0 10px; background: #f1f5f9; border: 1.5px solid var(--border); font-weight: 600; color: var(--muted); }
    .input-group .form-control { border-radius: 0 10px 10px 0; }
</style>
@endpush

@section('content')

<div class="page-header-bar">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0" style="font-size:.82rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.my-auctions') }}" class="text-white-50">My Auctions</a></li>
                <li class="breadcrumb-item active text-white">Edit</li>
            </ol>
        </nav>
        <h1><i class="bi bi-pencil-square me-2"></i>Edit Auction</h1>
        <p>Update your listing details and resubmit for approval.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Rejection notice --}}
            @if($auction->status === 'rejected' && $auction->rejection_reason)
                <div class="rejection-banner">
                    <div class="title"><i class="bi bi-x-circle me-2"></i>This auction was rejected</div>
                    <div class="reason"><strong>Reason:</strong> {{ $auction->rejection_reason }}</div>
                    <div class="mt-2" style="font-size:.82rem;color:#9f1239;">Please address the issue above and resubmit.</div>
                </div>
            @endif

            <form action="{{ route('auctions.update', $auction) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                {{-- Step 1: Basic Info --}}
                <div class="form-card mb-4">
                    <div class="step-header">
                        <div class="step-num">1</div>
                        <div>
                            <div class="step-title">Basic Information</div>
                            <div class="step-sub">Describe what you're selling</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- Title --}}
                        <div class="col-12">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="e.g. Apple MacBook Pro 16&quot; M3"
                                   value="{{ old('title', $auction->title) }}"
                                   maxlength="255" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">— Select a Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $auction->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Condition --}}
                        <div class="col-md-6">
                            <label class="form-label">Condition <span class="text-danger">*</span></label>
                            <select name="condition" class="form-select @error('condition') is-invalid @enderror" required>
                                <option value="">— Select Condition —</option>
                                <option value="new"         {{ old('condition', $auction->condition) === 'new' ? 'selected' : '' }}>New</option>
                                <option value="used"        {{ old('condition', $auction->condition) === 'used' ? 'selected' : '' }}>Used</option>
                                <option value="refurbished" {{ old('condition', $auction->condition) === 'refurbished' ? 'selected' : '' }}>Refurbished</option>
                            </select>
                            @error('condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" rows="6"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Describe your item in detail..."
                                      required>{{ old('description', $auction->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">Minimum 20 characters</small>
                        </div>

                        {{-- Location --}}
                        <div class="col-12">
                            <label class="form-label">Location <span class="text-muted fw-400">(optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="location"
                                       class="form-control @error('location') is-invalid @enderror"
                                       placeholder="e.g. New York, NY"
                                       value="{{ old('location', $auction->location) }}" maxlength="100">
                            </div>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Step 2: Pricing --}}
                <div class="form-card mb-4">
                    <div class="step-header">
                        <div class="step-num">2</div>
                        <div>
                            <div class="step-title">Pricing & Bidding</div>
                            <div class="step-sub">Update your price and bid increment</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Starting Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="starting_price"
                                       class="form-control @error('starting_price') is-invalid @enderror"
                                       value="{{ old('starting_price', $auction->starting_price) }}"
                                       min="0.01" step="0.01" required>
                            </div>
                            @error('starting_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Reserve Price <span class="text-muted fw-400">(optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="reserve_price"
                                       class="form-control @error('reserve_price') is-invalid @enderror"
                                       value="{{ old('reserve_price', $auction->reserve_price) }}"
                                       min="0" step="0.01">
                            </div>
                            @error('reserve_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Bid Increment <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="bid_increment"
                                       class="form-control @error('bid_increment') is-invalid @enderror"
                                       value="{{ old('bid_increment', $auction->bid_increment) }}"
                                       min="0.01" step="0.01" required>
                            </div>
                            @error('bid_increment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Step 3: Duration --}}
                <div class="form-card mb-4">
                    <div class="step-header">
                        <div class="step-num">3</div>
                        <div>
                            <div class="step-title">Auction Duration</div>
                            <div class="step-sub">When should bidding end?</div>
                        </div>
                    </div>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <label class="form-label">End Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="end_time"
                                   class="form-control @error('end_time') is-invalid @enderror"
                                   value="{{ old('end_time', $auction->end_time?->format('Y-m-d\TH:i')) }}"
                                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                                   required>
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">Must be at least 1 hour from now</small>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex flex-column gap-1">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDuration(1)">+1 Day</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDuration(3)">+3 Days</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDuration(7)">+7 Days</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 4: Images --}}
                <div class="form-card mb-4">
                    <div class="step-header">
                        <div class="step-num">4</div>
                        <div>
                            <div class="step-title">Photos</div>
                            <div class="step-sub">Upload new photos (replaces existing ones)</div>
                        </div>
                    </div>

                    {{-- Existing images display --}}
                    @if($auction->images && count($auction->images) > 0)
                        <div class="mb-3">
                            <label class="form-label text-muted" style="font-size:.82rem;">Current Images</label>
                            <div class="existing-imgs">
                                @foreach($auction->images as $img)
                                    <div class="existing-img-item">
                                        <img src="{{ Storage::url($img) }}" alt="Current image">
                                        <span class="badge-existing">Current</span>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted">Uploading new photos will replace all current images.</small>
                        </div>
                    @endif

                    <div class="upload-zone" id="uploadZone" onclick="document.getElementById('imageInput').click()">
                        <i class="bi bi-cloud-upload"></i>
                        <p class="fw-600 mt-2">Click to upload new photos</p>
                        <p style="font-size:.8rem;">JPG, PNG, WebP — max 2 MB each — leave empty to keep existing</p>
                    </div>
                    <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="d-none @error('images.*') is-invalid @enderror">
                    @error('images.*')
                        <div class="text-danger mt-1" style="font-size:.82rem;">{{ $message }}</div>
                    @enderror

                    <div class="preview-grid" id="previewGrid"></div>
                </div>

                {{-- Submit --}}
                <div class="d-flex gap-3 justify-content-end">
                    <a href="{{ route('dashboard.my-auctions') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 fw-700">
                        <i class="bi bi-send me-2"></i>Resubmit for Approval
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setDuration(days) {
    const d = new Date();
    d.setDate(d.getDate() + days);
    const pad = n => String(n).padStart(2, '0');
    const val = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
    document.querySelector('[name="end_time"]').value = val;
}

const input    = document.getElementById('imageInput');
const grid     = document.getElementById('previewGrid');
const zone     = document.getElementById('uploadZone');
let   fileList = [];

input.addEventListener('change', () => handleFiles(input.files));

zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('drag-over');
    handleFiles(e.dataTransfer.files);
});

function handleFiles(files) {
    Array.from(files).forEach(f => {
        if (!f.type.startsWith('image/')) return;
        if (fileList.length >= 8) return;
        if (f.size > 2 * 1024 * 1024) { alert(`${f.name} exceeds 2 MB limit.`); return; }
        fileList.push(f);
    });
    renderPreviews();
    syncInput();
}

function renderPreviews() {
    grid.innerHTML = '';
    fileList.forEach((f, i) => {
        const url  = URL.createObjectURL(f);
        const wrap = document.createElement('div');
        wrap.className = 'preview-item';
        wrap.innerHTML = `
            <img src="${url}" alt="Preview ${i+1}">
            <button type="button" class="remove-img" onclick="removeFile(${i})">×</button>`;
        grid.appendChild(wrap);
    });
}

function removeFile(i) {
    fileList.splice(i, 1);
    renderPreviews();
    syncInput();
}

function syncInput() {
    const dt = new DataTransfer();
    fileList.forEach(f => dt.items.add(f));
    input.files = dt.files;
}
</script>
@endpush
