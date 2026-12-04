@extends('layouts.public')

@section('title', __('app.nav.data') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="page-hero py-5">
    <div class="container hero-animate">
        <span class="badge badge-soft-green mb-2">Transparansi Lingkungan</span>
        <h1 class="section-title display-6 mb-2">{{ __('app.sections.environmental_data') }}</h1>
        <p class="text-secondary mb-3">Pemantauan indikator lingkungan secara berkala di RT 05 Villa Balaraja.</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach($datasets as $ds)
                <a href="{{ route('data.index', ['dataset' => $ds->slug]) }}"
                   class="btn btn-sm btn-rt px-3 {{ $activeDataset?->id === $ds->id ? 'btn-success' : 'btn-outline-success' }}">
                    {{ $ds->localizedName() }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if($activeDataset)
            <div class="card card-rt mb-4 reveal">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success">{{ $activeDataset->localizedName() }} ({{ $activeDataset->unit }})</h4>
                    <p class="small text-muted mb-3">{{ $activeDataset->localizedDescription() }}</p>
                    <canvas id="datasetChart" height="100"></canvas>
                </div>
            </div>

            <div class="card card-rt reveal">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tabel Pengukuran</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('app.common.date') }}</th>
                                    <th>Nilai ({{ $activeDataset->unit }})</th>
                                    <th>Lokasi</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activeDataset->entries->sortByDesc('measured_at') as $entry)
                                    <tr>
                                        <td>{{ $entry->measured_at->format('d M Y') }}</td>
                                        <td class="fw-semibold text-success">{{ number_format((float) $entry->value, 2, ',', '.') }} {{ $activeDataset->unit }}</td>
                                        <td>{{ $entry->location ?? '-' }}</td>
                                        <td class="small text-muted">{{ $entry->note ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">{{ __('app.common.no_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('chartjs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
@if($activeDataset)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('datasetChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($activeDataset->entries->pluck('measured_at')->map->format('d M Y')),
            datasets: [{
                label: @json($activeDataset->localizedName() . ' (' . $activeDataset->unit . ')'),
                data: @json($activeDataset->entries->pluck('value')),
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22, 163, 74, 0.14)',
                fill: true,
                tension: 0.35,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: { animation: { duration: 1100 } }
    });
});
</script>
@endif
@endpush
