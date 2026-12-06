@extends('layouts.public')

@section('title', $program->localized('title') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <a href="{{ route('programs.index') }}" class="btn btn-sm btn-outline-secondary btn-rt px-3 mb-4">
            <i class="bi bi-arrow-left me-1"></i>{{ __('app.common.all_programs') }}
        </a>
        <div class="card card-rt overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge badge-soft-green text-uppercase">{{ $program->status }}</span>
                    @if($program->started_at)
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">{{ $program->started_at->format('d M Y') }}</span>
                    @endif
                    @if($program->partner)
                        <span class="badge bg-success text-white rounded-pill px-3 py-2">{{ __('app.common.partner') }}: {{ $program->partner->name }}</span>
                    @endif
                </div>
                <h1 class="section-title display-6 mb-3">{{ $program->localized('title') }}</h1>
                <p class="lead text-secondary mb-4">{{ $program->localized('summary') }}</p>
                <hr class="opacity-10 my-4">
                <div class="fs-6 lh-lg text-dark" style="white-space: pre-line;">{{ $program->localized('content') }}</div>
            </div>
        </div>
    </div>
</section>
@endsection
