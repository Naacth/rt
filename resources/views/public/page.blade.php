@extends('layouts.public')

@section('title', $page->localizedTitle() . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
@php $locale = app()->getLocale(); @endphp
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">{{ $settings['org_name'] ?? 'RT 05 Villa Balaraja' }}</span>
        <h1 class="section-title display-6 mb-3">{{ $page->localizedTitle() }}</h1>
        <div class="lead text-secondary" style="white-space: pre-line; max-width: 820px;">{{ $page->localizedBody() }}</div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if(!empty($page->meta_json["vision_{$locale}"]))
            <div class="card card-rt mb-4 reveal">
                <div class="card-body p-4 p-lg-5">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <span class="icon-box mb-3"><i class="bi bi-eye-fill"></i></span>
                            <h4 class="fw-bold text-success">Visi Kami</h4>
                            <p class="text-secondary mb-0">{{ $page->meta_json["vision_{$locale}"] }}</p>
                        </div>
                        <div class="col-lg-7">
                            <span class="icon-box mb-3"><i class="bi bi-bullseye"></i></span>
                            <h4 class="fw-bold text-success">Misi &amp; Komitmen</h4>
                            <ul class="list-unstyled d-grid gap-2 mb-0">
                                @foreach($page->meta_json["missions_{$locale}"] ?? [] as $mission)
                                    <li class="d-flex gap-2 align-items-start">
                                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                        <span>{{ $mission }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(!empty($page->meta_json['pillars']))
            <div class="row g-4 stagger-children">
                @foreach($page->meta_json['pillars'] as $pillar)
                    <div class="col-md-4 reveal">
                        <div class="card card-rt card-hover h-100">
                            <div class="card-body p-4">
                                <span class="icon-box mb-3"><i class="bi bi-recycle"></i></span>
                                <h5 class="fw-bold text-success">{{ $pillar["title_{$locale}"] ?? $pillar['title_id'] }}</h5>
                                <p class="text-secondary small mb-0">{{ $pillar["desc_{$locale}"] ?? $pillar['desc_id'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
