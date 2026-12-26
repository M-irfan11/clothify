@extends('layout.master')

@section('head')
    <style>
        .website-images-page { background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .website-images-page .media-card, .website-images-page .media-heading { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .website-images-page .media-heading { padding: 24px 28px; }
        .website-images-page h1, .website-images-page h2 { color: #242136; }
        .website-images-page .media-muted { color: #747187; font-size: 13px; }
        .website-images-page .media-card { height: 100%; overflow: hidden; }
        .website-images-page .media-preview { align-items: center; aspect-ratio: 16 / 9; background: #f0edf4; color: #747187; display: flex; justify-content: center; overflow: hidden; }
        .website-images-page .media-preview img { height: 100%; object-fit: cover; width: 100%; }
        .website-images-page .media-card-body { padding: 20px; }
        .website-images-page .form-label { color: #393349; font-size: 12px; font-weight: 700; }
        .website-images-page .form-control { border-color: #e2dee9; border-radius: 9px; }
        @media (max-width: 767.98px) { .website-images-page .media-heading { padding: 20px; } }
    </style>
@endsection

@section('content')
    <main class="website-images-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger text-white" role="alert">{{ $errors->first() }}</div>
        @endif

        <header class="media-heading mb-4">
            <p class="text-uppercase fw-bold mb-2" style="color:#7041a5;font-size:11px;letter-spacing:.12em">Public website</p>
            <h1 class="h3 mb-2">Website images</h1>
            <p class="media-muted mb-0">Upload or replace approved images for each website section. Changes appear on the website after saving.</p>
        </header>

        <div class="row g-4">
            @foreach ($slots as $slot => $label)
                @php($image = $images->get($slot))
                <div class="col-md-6 col-xl-4">
                    <section class="media-card" aria-labelledby="slot-heading-{{ $slot }}">
                        <div class="media-preview">
                            @if ($image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text }}">
                            @else
                                <span>No image uploaded - website placeholder will show</span>
                            @endif
                        </div>
                        <div class="media-card-body">
                            <h2 id="slot-heading-{{ $slot }}" class="h5 mb-2">{{ $label }}</h2>
                            <p class="media-muted">{{ $image ? 'Current image' : 'No image yet' }}</p>
                            <form method="POST" action="{{ route('website-images.update', $slot) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <label class="form-label" for="image-{{ $slot }}">Choose image</label>
                                <input
                                    class="form-control mb-3"
                                    id="image-{{ $slot }}"
                                    name="image"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    required
                                >
                                <div class="form-text mb-3">JPEG, PNG or WebP; maximum 5 MB.</div>
                                <label class="form-label" for="alt-text-{{ $slot }}">Image description (alt text)</label>
                                <input
                                    class="form-control mb-3"
                                    id="alt-text-{{ $slot }}"
                                    name="alt_text"
                                    type="text"
                                    maxlength="180"
                                    value="{{ $image?->alt_text }}"
                                    placeholder="Describe what this image shows"
                                    required
                                >
                                <button class="btn btn-primary mb-0" type="submit">{{ $image ? 'Replace image' : 'Upload image' }}</button>
                            </form>
                            @if ($image)
                                <form class="mt-2" method="POST" action="{{ route('website-images.destroy', $slot) }}" onsubmit="return confirm('Remove this website image and restore its placeholder?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger mb-0" type="submit">Remove image</button>
                                </form>
                            @endif
                        </div>
                    </section>
                </div>
            @endforeach
        </div>
    </main>
@endsection
