@extends('layouts.public')

@section('title', __('app.nav.surveys') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">{{ __('app.nav.surveys') }}</span>
        <h1 class="section-title display-6 mb-2">{{ __('app.sections.active_surveys') }}</h1>
        <p class="text-secondary mb-0">Partisipasi warga tanpa login untuk meningkatkan pelayanan dan program lingkungan RT 05.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @forelse($surveys as $survey)
            <div class="card card-rt mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success">{{ $survey->localizedTitle() }}</h4>
                    <p class="text-secondary small">{{ $survey->localizedDescription() }}</p>
                    <form action="{{ route('surveys.submit', $survey->id) }}" method="POST">
                        @csrf
                        @foreach($survey->questions as $q)
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    {{ $loop->iteration }}. {{ $q->localizedQuestion() }}
                                    @if($q->is_required)<span class="text-danger">*</span>@endif
                                </label>
                                @if($q->type === 'rating')
                                    <div class="d-flex gap-3">
                                        @foreach($q->options ?? ['1','2','3','4','5'] as $opt)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="answers[{{ $q->id }}]" value="{{ $opt }}" id="q{{ $q->id }}_{{ $opt }}" @required($q->is_required)>
                                                <label class="form-check-label" for="q{{ $q->id }}_{{ $opt }}">{{ $opt }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($q->type === 'choice')
                                    <select name="answers[{{ $q->id }}]" class="form-select" @required($q->is_required)>
                                        <option value="">-- Pilih jawaban --</option>
                                        @foreach($q->options ?? [] as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <textarea name="answers[{{ $q->id }}]" rows="3" class="form-control" @required($q->is_required)></textarea>
                                @endif
                            </div>
                        @endforeach
                        <button type="submit" class="btn btn-success fw-semibold">Kirim Jawaban Survei</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="alert alert-info">{{ __('app.common.no_data') }}</div>
        @endforelse
    </div>
</section>
@endsection

