@extends('layouts.public')

@section('title', __('app.nav.programs') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">Inisiatif &amp; Kolaborasi</span>
        <h1 class="section-title display-6 mb-2">{{ __('app.nav.programs') }}</h1>
        <p class="text-secondary mb-0">Daftar program lingkungan, pemberdayaan warga, dan proyek kolaborasi CSR di RT 05 Villa Balaraja.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5 stagger-children">
            @forelse($programs as $program)
                <div class="col-md-4 reveal">
                    <div class="card card-rt card-hover h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge badge-soft-green text-uppercase">{{ $program->status }}</span>
                                @if($program->started_at)
                                    <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $program->started_at->format('M Y') }}</small>
                                @endif
                            </div>
                            <h5 class="fw-bold">{{ $program->localized('title') }}</h5>
                            @if($program->partner)
                                <div class="small text-success fw-semibold mb-2"><i class="bi bi-building me-1"></i>{{ $program->partner->name }}</div>
                            @endif
                            <p class="small text-secondary flex-grow-1">{{ $program->localized('summary') }}</p>
                            <a href="{{ route('programs.show', $program->slug) }}" class="btn btn-sm btn-outline-success btn-rt align-self-start px-3">
                                {{ __('app.common.read_more') }} <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info rounded-4">{{ __('app.common.no_data') }}</div></div>
            @endforelse
        </div>

        <h3 class="section-title h4 mb-3 reveal">Mitra Pendukung &amp; CSR</h3>
        <div class="row g-3 stagger-children">
            @foreach($partners as $partner)
                <div class="col-md-6 reveal">
                    <div class="card card-rt card-hover p-4 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <span class="icon-box flex-shrink-0"><i class="bi bi-buildings"></i></span>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $partner->name }}</h6>
                                <p class="small text-secondary mb-0">{{ $partner->localizedDescription() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
