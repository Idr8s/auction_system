@extends('layouts.app')

@section('title', 'List an Item for Auction')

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
        padding: 2.5rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        background: #f8fafc;
    }
    .upload-zone:hover, .upload-zone.drag-over {
        border-color: var(--primary);
        background: rgba(99,102,241,.04);
    }
    .upload-zone i { font-size: 2.5rem; color: var(--muted); }
    .upload-zone p { color: var(--muted); margin: .5rem 0 0; font-size: .9rem; }

    .preview-grid { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .75rem; }
    .preview-item { position: relative; }
    .preview-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }
    .preview-item .remove-img {
        position: absolute; top: -6px; right: -6px;
        width: 20px; height: 20px;
        background: var(--danger);
        color: #fff;
        border: none;
        border-radius: 50%;
        font-size: .7rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
    }

    .info-tip {
        background: rgba(99,102,241,.06);
        border: 1px solid rgba(99,102,241,.15);
        border-radius: 10px;
        padding: .75rem 1rem;
        font-size: .82rem;
        color: #4f46e5;
    }
    .info-tip i { margin-right: .4rem; }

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
                <li class="breadcrumb-item"><a href="{{ route('auctions.index') }}" class="text-white-50">Auctions</a></li>
                <li class="breadcrumb-item active text-white">List Item</li>
            </ol>
        </nav>
        <h1><i class="bi bi-plus-circle me-2"></i>List an Item for Auction</h1>
        <p>Fill in the details below. Your listing will go live after admin approval.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="info-tip mb-4">
                <i class="bi bi-shield-check"></i>
                <strong>Approval required.</strong> All listings are reviewed by our admin team before going live. This usually takes a few hours.
            </div>

            <form action="{{ route('auctions.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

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
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   placeholder="e.g. Apple MacBook Pro 16&quot; M3 — Excellent Condition"
                                   value="{{ old('title') }}" maxlength="255" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">Be specific and descriptive for better visibility</small>
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">— Select a Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                                <option value="new"         {{ old('condition') === 'new' ? 'selected' : '' }}>New</option>
                                <option value="used"        {{ old('condition') === 'used' ? 'selected' : '' }}>Used</option>
                                <option value="refurbished" {{ old('condition') === 'refurbished' ? 'selected' : '' }}>Refurbished</option>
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
                                      placeholder="Describe your item in detail — condition, specifications, any defects, what's included, etc."
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">Minimum 20 characters. Detailed descriptions attract more bidders.</small>
                        </div>

                        {{-- Location --}}
                        <div class="col-12">
                            <label class="form-label">Location <span class="text-muted fw-400">(optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                                       placeholder="e.g. New York, NY"
                                       value="{{ old('location') }}" maxlength="100">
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
                            <div class="step-sub">Set your starting price and bid rules</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- Starting Price --}}
                        <div class="col-md-4">
                            <label class="form-label">Starting Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="starting_price"
                                       class="form-control @error('starting_price') is-invalid @enderror"
                                       placeholder="0.00" value="{{ old('starting_price') }}"
                                       min="0.01" step="0.01" required>
                            </div>
                            @error('starting_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">The opening bid amount</small>
                        </div>

                        {{-- Reserve Price --}}
                        <div class="col-md-4">
                            <label class="form-label">Reserve Price <span class="text-muted fw-400">(optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="reserve_price"
                                       class="form-control @error('reserve_price') is-invalid @enderror"
                                       placeholder="0.00" value="{{ old('reserve_price') }}"
                                       min="0" step="0.01">
                            </div>
                            @error('reserve_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">Minimum to sell — hidden from bidders</small>
                        </div>

                        {{-- Bid Increment --}}
                        <div class="col-md-4">
                            <label class="form-label">Bid Increment <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="bid_increment"
                                       class="form-control @error('bid_increment') is-invalid @enderror"
                                       placeholder="1.00" value="{{ old('bid_increment', '1.00') }}"
                                       min="0.01" step="0.01" required>
                            </div>
                            @error('bid_increment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-1 d-block">Minimum raise per bid</small>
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
                                   value="{{ old('end_time') }}"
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
                            <div class="step-sub">Upload up to 8 images — more photos = more bids</div>
                        </div>
                    </div>

                    <div class="upload-zone" id="uploadZone" onclick="document.getElementById('imageInput').click()">
                        <i class="bi bi-cloud-upload"></i>
                        <p class="fw-600 mt-2">Click to upload photos</p>
                        <p style="font-size:.8rem;">JPG, PNG, WebP — max 2 MB each</p>
                    </div>
                    <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="d-none @error('images.*') is-invalid @enderror">
                    @error('images.*')
                        <div class="text-danger mt-1" style="font-size:.82rem;">{{ $message }}</div>
                    @enderror

                    <div class="preview-grid" id="previewGrid"></div>
                </div>

                {{-- Submit --}}
                <div class="d-flex gap-3 justify-content-end">
                    <a href="{{ route('auctions.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 fw-700">
                        <i class="bi bi-send me-2"></i>Submit for Approval
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Quick duration shortcuts
function setDuration(days) {
    const d = new Date();
    d.setDate(d.getDate() + days);
    const pad = n => String(n).padStart(2, '0');
    const val = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
    document.querySelector('[name="end_time"]').value = val;
}

// Image upload preview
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
