@extends('layouts.public')

@section('title', __('app.documents.title') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">Layanan Warga</span>
        <h1 class="section-title display-6 mb-2">{{ __('app.documents.title') }}</h1>
        <p class="text-secondary">{{ __('app.documents.subtitle') }}</p>
        <form method="GET" class="row g-2 mt-3">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('app.documents.search_placeholder') }}">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">{{ __('app.documents.all_categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected($selectedCategory === $cat->slug)>{{ $cat->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-success flex-grow-1" type="submit"><i class="bi bi-search me-1"></i>{{ __('app.common.filter') }}</button>
                <a href="{{ route('documents.public') }}" class="btn btn-outline-secondary">{{ __('app.common.reset') }}</a>
            </div>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($documents as $doc)
                <div class="col-lg-6">
                    <div class="card card-rt h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-soft-green">{{ $doc->category?->localizedName() }}</span>
                                <span class="badge bg-light text-dark border text-uppercase">{{ $doc->file_type }} · {{ $doc->formatted_size }}</span>
                            </div>
                            <h5 class="fw-bold">{{ $doc->localized('title') }}</h5>
                            <p class="small text-secondary">{{ $doc->localized('description') }}</p>

                            @if($doc->localized('requirements'))
                                <div class="p-3 bg-light rounded-3 border small mb-3 flex-grow-1">
                                    <div class="fw-semibold text-success mb-1"><i class="bi bi-list-check me-1"></i>{{ __('app.documents.requirements') }}</div>
                                    <div style="white-space: pre-line;">{{ $doc->localized('requirements') }}</div>
                                </div>
                            @endif

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-auto pt-2 border-top small text-muted">
                                <span>{{ __('app.documents.version') }} {{ $doc->version }} · {{ $doc->download_count }} {{ __('app.documents.downloads') }}</span>
                                <a href="{{ route('documents.download', $doc->id) }}" class="btn btn-success btn-sm fw-semibold">
                                    <i class="bi bi-download me-1"></i>{{ __('app.documents.download') }}
                                </a>
                            </div>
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

