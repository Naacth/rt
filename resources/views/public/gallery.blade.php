@extends('layouts.public')

@section('title', __('app.nav.gallery') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">{{ __('app.nav.gallery') }}</span>
        <h1 class="section-title display-6 mb-0">{{ __('app.sections.gallery') }}</h1>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('gallery.index') }}" class="btn btn-sm {{ !$selectedAlbum ? 'btn-success' : 'btn-outline-success' }}">Semua Album</a>
            @foreach($albums as $album)
                <a href="{{ route('gallery.index', ['album' => $album]) }}" class="btn btn-sm {{ $selectedAlbum === $album ? 'btn-success' : 'btn-outline-success' }}">{{ $album }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($items as $item)
                <div class="col-md-4">
                    <div class="card card-rt card-hover overflow-hidden h-100" role="button"
                         data-bs-toggle="modal" data-bs-target="#lightboxModal"
                         data-img="{{ asset($item->image_path) }}"
                         data-title="{{ $item->title }}"
                         data-caption="{{ $item->localizedCaption() }}">
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="card-img-top" style="height: 220px; object-fit: cover;" loading="lazy">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge badge-soft-green">{{ $item->album }}</span>
                                <small class="text-muted">{{ $item->taken_at?->format('d M Y') }}</small>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $item->title }}</h6>
                            <p class="small text-secondary mb-0">{{ $item->localizedCaption() }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">{{ __('app.common.no_data') }}</div></div>
            @endforelse
        </div>
    </div>
</section>

<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 overflow-hidden">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="lightboxTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 bg-dark text-center">
                <img id="lightboxImg" src="" alt="" class="img-fluid w-100" style="max-height: 70vh; object-fit: contain;">
            </div>
            <div class="modal-footer justify-content-start">
                <p id="lightboxCaption" class="small text-muted mb-0"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('lightboxModal')?.addEventListener('show.bs.modal', function (event) {
    const card = event.relatedTarget;
    document.getElementById('lightboxImg').src = card.getAttribute('data-img');
    document.getElementById('lightboxTitle').textContent = card.getAttribute('data-title');
    document.getElementById('lightboxCaption').textContent = card.getAttribute('data-caption');
});
</script>
@endpush

