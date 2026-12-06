@extends('layouts.public')

@section('title', ($settings['org_name'] ?? 'RT 05 Villa Balaraja') . ' — ' . ($settings['tagline_'.app()->getLocale()] ?? ''))

@section('content')
@php $locale = app()->getLocale(); @endphp

<!-- Hero + Quick Contact Form -->
<section class="hero-section py-5 py-lg-6">
    <div class="hero-grid"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="container py-lg-4 position-relative">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7 hero-animate">
                <span class="badge bg-white bg-opacity-15 border border-white border-opacity-25 text-white fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-leaf-fill text-warning me-1"></i>{{ __('app.hero.badge') }}
                </span>
                <h1 class="display-5 fw-bold mb-3 lh-sm">
                    {{ $settings["hero_title_{$locale}"] ?? ($settings['hero_title_id'] ?? 'RT 05 Villa Balaraja') }}
                </h1>
                <p class="lead opacity-90 mb-4" style="max-width: 600px;">
                    {{ $settings["hero_subtitle_{$locale}"] ?? ($settings['hero_subtitle_id'] ?? '') }}
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('programs.index') }}" class="btn btn-light text-success btn-rt px-4 py-2 shadow-sm">
                        <i class="bi bi-compass me-1"></i>{{ __('app.hero.cta_programs') }}
                    </a>
                    <a href="{{ route('cash.public') }}" class="btn btn-outline-light btn-rt px-4 py-2">
                        <i class="bi bi-wallet2 me-1"></i>{{ __('app.nav.cash') }}
                    </a>
                    <a href="{{ route('documents.public') }}" class="btn btn-outline-light btn-rt px-4 py-2">
                        <i class="bi bi-file-earmark-arrow-down me-1"></i>{{ __('app.nav.documents') }}
                    </a>
                </div>
                <div class="d-inline-flex align-items-center gap-3 bg-white bg-opacity-10 border border-white border-opacity-15 rounded-4 px-3 py-2 backdrop-blur">
                    <div class="text-warning fs-5 fw-bold">
                        <i class="bi bi-star-fill me-1"></i><span class="count-up" data-target="{{ $settings['google_rating'] ?? '4.9' }}" data-decimals="1">{{ $settings['google_rating'] ?? '4.9' }}</span>
                    </div>
                    <div class="vr bg-white opacity-25"></div>
                    <div class="small">
                        <strong>Google Rating</strong> · <span class="count-up" data-target="{{ $settings['google_reviews_count'] ?? '128' }}">{{ $settings['google_reviews_count'] ?? '128' }}</span> ulasan warga &amp; mitra
                    </div>
                </div>
            </div>
            <div class="col-lg-5 hero-animate-delay">
                <div class="card glass-card border-0 text-dark rounded-4 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="icon-box"><i class="bi bi-chat-dots-fill"></i></span>
                            <div>
                                <h5 class="fw-bold text-success mb-0">{{ __('app.hero.quick_contact') }}</h5>
                                <small class="text-muted">Aspirasi warga &amp; kemitraan CSR</small>
                            </div>
                        </div>
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <input type="text" name="_hp_website" class="d-none" tabindex="-1" autocomplete="off">
                            <div class="mb-2">
                                <input type="text" name="name" class="form-control rounded-3" placeholder="{{ __('app.form.name') }}" required value="{{ old('name') }}">
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control rounded-3" placeholder="{{ __('app.form.email') }}" required value="{{ old('email') }}">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="phone" class="form-control rounded-3" placeholder="{{ __('app.form.phone') }}" value="{{ old('phone') }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" rows="3" class="form-control rounded-3" placeholder="{{ __('app.form.message') }}" required>{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-rt w-100 py-2">
                                <i class="bi bi-send me-1"></i>{{ __('app.form.submit') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision, Mission & Eco Edu Farm -->
<section class="py-5 bg-white border-bottom">
    <div class="container py-lg-2">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7 reveal reveal-left">
                <div class="card-rt p-4 p-lg-5 h-100 bg-light bg-opacity-60">
                    <span class="badge badge-soft-green mb-2">{{ __('app.nav.about') }}</span>
                    <h2 class="section-title h3 mb-3">{{ __('app.sections.mission_title') }}</h2>
                    @if($aboutPage)
                        <p class="text-secondary mb-3">{{ $aboutPage->meta_json["vision_{$locale}"] ?? $aboutPage->localizedBody() }}</p>
                        @php $missions = $aboutPage->meta_json["missions_{$locale}"] ?? []; @endphp
                        @if(!empty($missions))
                            <ul class="list-unstyled d-grid gap-2 mt-3 mb-0">
                                @foreach($missions as $m)
                                    <li class="d-flex gap-2 align-items-start">
                                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                        <span>{{ $m }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @endif
                </div>
            </div>
            <div class="col-lg-5 reveal reveal-right">
                <div class="p-4 p-lg-5 rounded-4 text-white h-100 d-flex flex-column justify-content-between shadow-sm" style="background: linear-gradient(145deg, #0b3b24, #15803d);">
                    <div>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-3 fw-semibold">Model Terpadu</span>
                        <h3 class="h3 fw-bold mb-3">{{ $ecoFarmPage?->localizedTitle() ?? __('app.sections.eco_edu_farm') }}</h3>
                        <p class="opacity-90">{{ $ecoFarmPage?->localizedBody() }}</p>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('page', 'pengelolaan-limbah') }}" class="btn btn-light text-success btn-rt px-4">
                            {{ __('app.common.read_more') }} <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Programs & CSR -->
<section class="py-5">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 reveal">
            <div>
                <span class="badge badge-soft-green mb-2">{{ __('app.nav.programs') }}</span>
                <h2 class="section-title h3 mb-0">{{ __('app.sections.featured_programs') }}</h2>
            </div>
            <a href="{{ route('programs.index') }}" class="btn btn-outline-success btn-sm btn-rt px-3">{{ __('app.common.all_programs') }} <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4 stagger-children">
            @foreach($featuredPrograms as $program)
                <div class="col-md-4 reveal">
                    <div class="card card-rt card-hover h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge badge-soft-green text-uppercase">{{ $program->status }}</span>
                                @if($program->partner)
                                    <small class="text-muted text-truncate ms-2"><i class="bi bi-building me-1"></i>{{ $program->partner->name }}</small>
                                @endif
                            </div>
                            <h5 class="fw-bold text-dark mb-2">{{ $program->localized('title') }}</h5>
                            <p class="text-secondary small flex-grow-1 mb-3">{{ $program->localized('summary') }}</p>
                            <a href="{{ route('programs.show', $program->slug) }}" class="btn btn-sm btn-outline-success btn-rt align-self-start px-3">
                                {{ __('app.common.read_more') }} <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Cash Transparency & Environmental Data Preview -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container py-lg-2">
        <div class="row g-4">
            <div class="col-lg-6 reveal reveal-left">
                <div class="card card-rt card-hover h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="section-title h4 mb-0"><i class="bi bi-cash-stack me-2 text-success"></i>{{ __('app.sections.cash_summary') }}</h3>
                            <span class="badge badge-soft-green">{{ $cashSummary['period'] }}</span>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-4 border">
                                    <div class="small text-muted">{{ __('app.cash.total_income') }}</div>
                                    <div class="fw-bold text-success fs-5 count-up" data-prefix="Rp " data-target="{{ $cashSummary['total_income'] }}">Rp {{ number_format($cashSummary['total_income'], 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-4 border">
                                    <div class="small text-muted">{{ __('app.cash.total_expense') }}</div>
                                    <div class="fw-bold text-danger fs-5 count-up" data-prefix="Rp " data-target="{{ $cashSummary['total_expense'] }}">Rp {{ number_format($cashSummary['total_expense'], 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 rounded-4 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #14532d, #16a34a);">
                                    <span>{{ __('app.cash.current_balance') }}</span>
                                    <strong class="fs-5 count-up" data-prefix="Rp " data-target="{{ $cashSummary['closing_balance'] }}">Rp {{ number_format($cashSummary['closing_balance'], 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('cash.public') }}" class="btn btn-success btn-sm btn-rt px-3">{{ __('app.common.view_all') }} <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 reveal reveal-right">
                <div class="card card-rt card-hover h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="section-title h4 mb-0"><i class="bi bi-graph-up-arrow me-2 text-success"></i>{{ __('app.sections.environmental_data') }}</h3>
                            <a href="{{ route('data.index') }}" class="btn btn-outline-success btn-sm btn-rt px-3">{{ __('app.common.view_all') }}</a>
                        </div>
                        @if($datasets->first())
                            @php $ds = $datasets->first(); @endphp
                            <p class="small text-muted mb-2">{{ $ds->localizedName() }} ({{ $ds->unit }})</p>
                            <canvas id="homeDatasetChart" height="145"></canvas>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials & Active Survey -->
<section class="py-5">
    <div class="container py-lg-2">
        <div class="text-center mb-4 reveal">
            <span class="badge badge-soft-green mb-2">Testimoni</span>
            <h2 class="section-title h3 mb-0">{{ __('app.sections.testimonials') }}</h2>
        </div>
        <div class="row g-4 mb-5 stagger-children">
            @foreach($testimonials as $testi)
                <div class="col-md-4 reveal">
                    <div class="card card-rt card-hover h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="text-warning mb-2">
                                @for($i = 0; $i < $testi->rating; $i++) <i class="bi bi-star-fill"></i> @endfor
                            </div>
                            <p class="small fst-italic text-secondary flex-grow-1">"{{ $testi->localizedContent() }}"</p>
                            <div class="pt-3 border-top">
                                <div class="fw-bold">{{ $testi->name }}</div>
                                <div class="small text-muted">{{ $testi->role }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($activeSurveys->isNotEmpty())
            <div class="p-4 p-lg-5 rounded-4 bg-success-subtle border border-success border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-3 reveal shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box bg-white"><i class="bi bi-clipboard2-check"></i></span>
                    <div>
                        <h4 class="fw-bold text-success mb-1">{{ __('app.sections.active_surveys') }}</h4>
                        <p class="mb-0 small text-dark">{{ $activeSurveys->first()->localizedTitle() }}</p>
                    </div>
                </div>
                <a href="{{ route('surveys.public') }}" class="btn btn-success btn-rt px-4">Isi Survei Warga <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        @endif
    </div>
</section>

<!-- Gallery Preview -->
<section class="py-5 bg-white border-top">
    <div class="container py-lg-2">
        <div class="d-flex justify-content-between align-items-end mb-4 reveal">
            <div>
                <span class="badge badge-soft-green mb-2">{{ __('app.nav.gallery') }}</span>
                <h2 class="section-title h3 mb-0">{{ __('app.sections.gallery') }}</h2>
            </div>
            <a href="{{ route('gallery.index') }}" class="btn btn-outline-success btn-sm btn-rt px-3">{{ __('app.common.view_all') }}</a>
        </div>
        <div class="row g-4 stagger-children">
            @foreach($galleries as $item)
                @php $photoCount = $item->photos_count > 0 ? $item->photos_count : ($item->image_path ? 1 : 0); @endphp
                <div class="col-md-4 reveal">
                    <div class="card card-rt card-hover overflow-hidden h-100 position-relative">
                        <div class="img-zoom-wrap position-relative">
                            <img src="{{ asset($item->coverImage()) }}" alt="{{ $item->title }}" class="card-img-top" style="height: 220px; object-fit: cover;" loading="lazy">
                            @if($photoCount > 1)
                                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2 rounded-pill px-2 py-1">
                                    <i class="bi bi-images me-1"></i>{{ $photoCount }} Foto
                                </span>
                            @endif
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-soft-green">{{ $item->album }}</span>
                                @if($item->taken_at)
                                    <small class="text-muted">{{ $item->taken_at->format('d M Y') }}</small>
                                @endif
                            </div>
                            <h6 class="fw-bold mb-1">{{ $item->title }}</h6>
                            <p class="small text-muted flex-grow-1 mb-3">{{ $item->localizedCaption() }}</p>
                            <a href="{{ route('gallery.show', $item) }}" class="btn btn-sm btn-outline-success btn-rt align-self-start px-3 stretched-link">
                                {{ __('app.common.activity_detail') }} <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Collaboration / CSR & Foundation -->
<section class="py-5">
    <div class="container py-lg-2">
        <div class="row g-4">
            <div class="col-lg-6 reveal reveal-left">
                <div class="p-4 p-lg-5 rounded-4 text-white h-100 shadow-sm" style="background: linear-gradient(135deg, #14532d, #16a34a);">
                    <h3 class="fw-bold mb-2">{{ __('app.sections.collaboration') }}</h3>
                    <p class="small opacity-90 mb-4">{{ $settings["donation_note_{$locale}"] ?? '' }}</p>
                    <div class="bg-white text-dark rounded-4 p-3 mb-4 shadow-sm">
                        <div class="small text-muted">Rekening Resmi Donasi / CSR</div>
                        <div class="fw-bold fs-5 text-success">{{ $settings['bank_name'] ?? '-' }} — {{ $settings['bank_account_number'] ?? '-' }}</div>
                        <div class="small">a.n. {{ $settings['bank_account_holder'] ?? '-' }}</div>
                    </div>
                    <a href="{{ route('contact.index') }}" class="btn btn-light text-success btn-rt px-4">{{ __('app.hero.quick_contact') }}</a>
                </div>
            </div>
            <div class="col-lg-6 reveal reveal-right">
                <div class="card card-rt p-4 p-lg-5 h-100">
                    <h3 class="section-title h4 mb-2">{{ $foundationPage?->localizedTitle() ?? __('app.sections.foundation') }}</h3>
                    <p class="small text-secondary mb-3">{{ $foundationPage?->localizedBody() }}</p>
                    @php $committee = $foundationPage?->meta_json['committee'] ?? []; @endphp
                    @if(!empty($committee))
                        <div class="row g-2 mt-1">
                            @foreach($committee as $member)
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border small h-100">
                                        <div class="text-muted" style="font-size: 0.74rem;">{{ $member['role'] }}</div>
                                        <div class="fw-bold text-dark">{{ $member['name'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('chartjs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
@if($datasets->first())
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('homeDatasetChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($datasets->first()->entries->pluck('measured_at')->map->format('d M Y')),
            datasets: [{
                label: @json($datasets->first()->localizedName() . ' (' . $datasets->first()->unit . ')'),
                data: @json($datasets->first()->entries->pluck('value')),
                backgroundColor: 'rgba(22, 163, 74, 0.78)',
                borderRadius: 8
            }]
        },
        options: { responsive: true, animation: { duration: 1100 }, plugins: { legend: { display: true } } }
    });
});
</script>
@endif
@endpush
