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
                @php $photoCount = $item->photos_count > 0 ? $item->photos_count : ($item->image_path ? 1 : 0); @endphp
                <div class="col-md-4">
                    <div class="card card-rt card-hover overflow-hidden h-100 position-relative">
                        <div class="img-zoom-wrap position-relative">
                            <img src="{{ asset($item->coverImage()) }}" alt="{{ $item->title }}" class="card-img-top" style="height: 220px; object-fit: cover;" loading="lazy">
                            @if($photoCount > 1)
                                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2 rounded-pill px-2 py-1">
                                    <i class="bi bi-images me-1"></i>{{ $photoCount }} Foto
                                </span>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge badge-soft-green">{{ $item->album }}</span>
                                <small class="text-muted">{{ $item->taken_at?->format('d M Y') }}</small>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $item->title }}</h6>
                            <p class="small text-secondary flex-grow-1 mb-3">{{ $item->localizedCaption() }}</p>
                            <a href="{{ route('gallery.show', $item) }}" class="btn btn-sm btn-outline-success btn-rt align-self-start px-3 stretched-link">
                                {{ __('app.common.activity_detail') }} <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">{{ __('app.common.no_data') }}</div></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
