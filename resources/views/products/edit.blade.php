@extends('layout.master')

@section('head')
    <style>
        .so-form-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-form-page .so-topbar, .so-form-page .so-card, .so-form-page .so-stat, .so-form-page .so-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-form-page .so-topbar { padding: 24px 28px; }
        .so-form-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-form-page h1, .so-form-page h5, .so-form-page .so-value { color: var(--so-ink); }
        .so-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-form-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-form-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .so-form-page .so-section-title { align-items: center; display: flex; gap: 12px; }
        .so-form-page .so-section-icon { align-items: center; background: var(--so-purple-soft); border-radius: 10px; color: var(--so-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .so-form-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .so-form-page .so-status-active { background: #d4f1df; color: #146c3c; }
        .so-form-page .so-status-inactive { background: #fde4e4; color: #b42318; }
        .so-form-page .so-card { padding: 28px; }
        .so-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .so-form-page .form-control, .so-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .so-form-page textarea.form-control { min-height: 90px; }
        .so-form-page .form-control:focus, .so-form-page .form-select:focus { border-color: var(--so-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .so-form-page .field-hint { color: var(--so-muted); font-size: 11px; margin-top: 7px; }
        .so-form-page .so-side-card { padding: 22px; }
        @media (max-width: 767.98px) { .so-form-page .so-topbar, .so-form-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="so-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif
        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="so-eyebrow mb-2">Catalog / Edit product</div><h1 class="mb-2">Edit {{ $product->product_name }}</h1><p class="so-meta mb-0">Update the product details below.</p></div>
                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View product</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="so-card">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="so-section-title mb-4"><span class="so-section-icon">01</span><div><h5 class="mb-1">Product information</h5><p class="so-meta mb-0">Code, name and a short description.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="product_code" class="form-label">Product code <span class="text-danger">*</span></label>
                                <input id="product_code" name="product_code" type="text" maxlength="30" value="{{ old('product_code', $product->product_code) }}" class="form-control @error('product_code') is-invalid @enderror" placeholder="e.g. PRD-001" required>
                                <div class="field-hint">A unique code to identify this product.</div>
                                @error('product_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="product_name" class="form-label">Product name <span class="text-danger">*</span></label>
                                <input id="product_name" name="product_name" type="text" maxlength="150" value="{{ old('product_name', $product->product_name) }}" class="form-control @error('product_name') is-invalid @enderror" required>
                                @error('product_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Description <span class="text-secondary">(optional)</span></label>
                                <textarea id="description" name="description" rows="3" maxlength="255" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="so-section-title mb-4"><span class="so-section-icon">02</span><div><h5 class="mb-1">Classification</h5><p class="so-meta mb-0">Category, fabric type and availability.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="">Select category</option>
                                    @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('category', $product->category) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="febric_type" class="form-label">Febric type <span class="text-danger">*</span></label>
                                <select id="febric_type" name="febric_type" class="form-select @error('febric_type') is-invalid @enderror" required>
                                    <option value="">Select febric type</option>
                                    @foreach (\App\Models\Product::FEBRIC_TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('febric_type', $product->febric_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('febric_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\Product::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $product->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="so-section-title mb-4"><span class="so-section-icon">03</span><div><h5 class="mb-1">Public catalog</h5><p class="so-meta mb-0">Only active products marked as published appear publicly.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="moq" class="form-label">Minimum order quantity <span class="text-danger">*</span></label>
                                <input id="moq" name="moq" type="number" min="1" max="1000000" value="{{ old('moq', $product->moq) }}" class="form-control @error('moq') is-invalid @enderror" required>
                                @error('moq') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 d-flex flex-column justify-content-center gap-2">
                                <div>
                                    <input type="hidden" name="is_published" value="0">
                                    <input id="is_published" name="is_published" type="checkbox" value="1" class="form-check-input" @checked(old('is_published', $product->is_published))>
                                    <label for="is_published" class="form-check-label ms-1">Publish on the public website</label>
                                </div>
                                <div>
                                    <input type="hidden" name="is_featured" value="0">
                                    <input id="is_featured" name="is_featured" type="checkbox" value="1" class="form-check-input" @checked(old('is_featured', $product->is_featured))>
                                    <label for="is_featured" class="form-check-label ms-1">Feature in the catalog</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="images" class="form-label">Add product images</label>
                                <input id="images" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
                                <div class="field-hint">Upload up to 8 JPEG, PNG or WebP images, maximum 5 MB each.</div>
                                @error('images') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @error('images.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
                @if ($product->images->isNotEmpty())
                    <div class="so-card mt-4">
                        <div class="so-section-title mb-4"><span class="so-section-icon"><span class="material-symbols-rounded">photo_library</span></span><div><h5 class="mb-1">Current images</h5><p class="so-meta mb-0">Remove any image that should no longer appear in the public catalog.</p></div></div>
                        <div class="row g-3">
                            @foreach ($product->images as $image)
                                <div class="col-sm-6 col-lg-4">
                                    <div class="border rounded-3 p-2 h-100">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text ?: $product->product_name }}" class="img-fluid rounded-2 w-100" style="height: 150px; object-fit: cover;">
                                        <form action="{{ route('products.images.destroy', [$product, $image]) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this product image?')">Remove image</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-xl-4"><div class="so-side-card"><div class="d-flex gap-3 align-items-start"><div class="so-section-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this product</h5><p class="so-meta mb-0">Changes are applied to the catalog as soon as you save.</p></div></div></div></div>
        </div>
    </div>
@endsection