@extends('layouts.public')

@section('title', __('app.nav.contact') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">{{ __('app.nav.contact') }}</span>
        <h1 class="section-title display-6 mb-2">{{ __('app.hero.quick_contact') }}</h1>
        <p class="text-secondary mb-0">Aspirasi warga, pertanyaan layanan, dan kemitraan CSR.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card card-rt">
                    <div class="card-body p-4 p-lg-5">
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <input type="text" name="_hp_website" class="d-none" tabindex="-1" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">{{ __('app.form.name') }}</label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('app.form.email') }}</label>
                                    <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('app.form.phone') }}</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('app.form.message') }}</label>
                                <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-rt px-4">{{ __('app.form.submit') }}</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card card-rt mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-success">Sekretariat RT 05 Villa Balaraja</h5>
                        <p class="small text-secondary">{{ $settings['contact_address'] ?? '' }}</p>
                        <p class="small mb-1"><i class="bi bi-telephone me-2 text-success"></i>{{ $settings['contact_phone'] ?? '' }}</p>
                        <p class="small mb-0"><i class="bi bi-envelope me-2 text-success"></i>{{ $settings['contact_email'] ?? '' }}</p>
                    </div>
                </div>
                <div class="card border-0 text-white rounded-4" style="background: linear-gradient(145deg, #0b3b24, #15803d);">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Donasi & Kemitraan CSR</h5>
                        <p class="small opacity-90">{{ $settings['donation_note_'.app()->getLocale()] ?? '' }}</p>
                        <div class="bg-white text-dark rounded-3 p-3">
                            <div class="fw-bold">{{ $settings['bank_name'] ?? '-' }}: {{ $settings['bank_account_number'] ?? '-' }}</div>
                            <div class="small">a.n. {{ $settings['bank_account_holder'] ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

