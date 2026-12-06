@extends('layouts.public')

@section('title', $gallery->title . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
@php $photos = $gallery->allPhotos()->values(); @endphp

<section class="page-hero py-5">
    <div class="container hero-animate">
        <a href="{{ route('gallery.index') }}" class="btn btn-sm btn-outline-secondary btn-rt px-3 mb-4">
            <i class="bi bi-arrow-left me-1"></i>{{ __('app.common.all_gallery') }}
        </a>
        <div class="card card-rt overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge badge-soft-green">{{ $gallery->album }}</span>
                    @if($gallery->taken_at)
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                            <i class="bi bi-calendar-event me-1"></i>{{ $gallery->taken_at->format('d M Y') }}
                        </span>
                    @endif
                    <span class="badge bg-success text-white rounded-pill px-3 py-2">
                        <i class="bi bi-images me-1"></i>{{ $photos->count() }} Foto
                    </span>
                </div>
                <h1 class="section-title display-6 mb-3">{{ $gallery->title }}</h1>
                @if($gallery->localizedCaption())
                    <p class="lead text-secondary mb-0">{{ $gallery->localizedCaption() }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($photos as $idx => $photo)
                <div class="{{ $photos->count() === 1 ? 'col-lg-8 mx-auto' : 'col-md-6 col-lg-4' }}">
                    <div class="card card-rt card-hover overflow-hidden h-100" role="button"
                         data-bs-toggle="modal" data-bs-target="#galleryLightboxModal"
                         data-index="{{ $idx }}">
                        <div class="img-zoom-wrap position-relative">
                            <img src="{{ asset($photo->image_path) }}" alt="{{ $gallery->title }} — Foto {{ $idx + 1 }}" class="w-100" style="height: {{ $photos->count() === 1 ? '440px' : '260px' }}; object-fit: cover;" loading="lazy">
                            <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2 rounded-pill">
                                <i class="bi bi-arrows-fullscreen me-1"></i>Foto {{ $idx + 1 }}/{{ $photos->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">{{ __('app.common.no_data') }}</div></div>
            @endforelse
        </div>
    </div>
</section>

@if($photos->isNotEmpty())
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-4 overflow-hidden">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold mb-0">{{ $gallery->title }}</h5>
                    <small class="text-muted" id="lightboxCounter"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 bg-dark text-center position-relative">
                <img id="lightboxImg" src="" alt="{{ $gallery->title }}" class="img-fluid w-100" style="max-height: 75vh; object-fit: contain;">
                @if($photos->count() > 1)
                    <button type="button" id="lightboxPrev" class="btn btn-dark bg-opacity-75 position-absolute top-50 start-0 translate-middle-y ms-2 rounded-circle" aria-label="Foto sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" id="lightboxNext" class="btn btn-dark bg-opacity-75 position-absolute top-50 end-0 translate-middle-y me-2 rounded-circle" aria-label="Foto berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                @endif
            </div>
            @if($gallery->localizedCaption())
                <div class="modal-footer justify-content-start">
                    <p class="small text-muted mb-0">{{ $gallery->localizedCaption() }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if($photos->isNotEmpty())
<script>
(function () {
    const photoUrls = @json($photos->map(fn ($p) => asset($p->image_path))->values());
    let currentIndex = 0;

    const modalEl = document.getElementById('galleryLightboxModal');
    const imgEl = document.getElementById('lightboxImg');
    const counterEl = document.getElementById('lightboxCounter');
    const prevBtn = document.getElementById('lightboxPrev');
    const nextBtn = document.getElementById('lightboxNext');

    function renderPhoto(idx) {
        currentIndex = (idx + photoUrls.length) % photoUrls.length;
        imgEl.src = photoUrls[currentIndex];
        counterEl.textContent = 'Foto ' + (currentIndex + 1) + ' dari ' + photoUrls.length;
    }

    modalEl?.addEventListener('show.bs.modal', function (event) {
        const idx = parseInt(event.relatedTarget?.getAttribute('data-index') || '0', 10);
        renderPhoto(idx);
    });

    prevBtn?.addEventListener('click', function () { renderPhoto(currentIndex - 1); });
    nextBtn?.addEventListener('click', function () { renderPhoto(currentIndex + 1); });

    document.addEventListener('keydown', function (e) {
        if (!modalEl?.classList.contains('show')) return;
        if (e.key === 'ArrowLeft') renderPhoto(currentIndex - 1);
        if (e.key === 'ArrowRight') renderPhoto(currentIndex + 1);
    });
})();
</script>
@endif
@endpush
