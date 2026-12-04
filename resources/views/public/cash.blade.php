@extends('layouts.public')

@section('title', __('app.nav.cash') . ' — ' . ($settings['org_name'] ?? 'RT 05 Villa Balaraja'))

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h1 class="section-title display-6 mb-1">{{ __('app.sections.cash_summary') }}</h1>
                <p class="text-secondary small mb-0">{{ __('app.cash.privacy_note') }}</p>
            </div>
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="month" name="period" value="{{ $period }}" class="form-control form-control-sm">
                <select name="category_id" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-success" type="submit">{{ __('app.common.filter') }}</button>
            </form>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                    <div class="small text-muted">{{ __('app.cash.opening_balance') }}</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($summary['opening_balance'], 0, ',', '.') }}</div>
                </div></div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                    <div class="small text-muted">{{ __('app.cash.total_income') }}</div>
                    <div class="fs-5 fw-bold text-success">+ Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</div>
                </div></div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                    <div class="small text-muted">{{ __('app.cash.total_expense') }}</div>
                    <div class="fs-5 fw-bold text-danger">- Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</div>
                </div></div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm rounded-4 bg-success text-white h-100"><div class="card-body">
                    <div class="small opacity-75">{{ __('app.cash.current_balance') }}</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($summary['closing_balance'], 0, ',', '.') }}</div>
                </div></div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Pengeluaran per Kategori ({{ $period }})</h5>
                        @if($summary['expense_by_category']->isNotEmpty())
                            <canvas id="publicExpenseChart" height="190"></canvas>
                        @else
                            <p class="text-muted small mb-0">{{ __('app.common.no_data') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Statistik Hunian Wilayah (Agregat)</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <div class="small text-muted">{{ __('app.cash.menetap_count') }}</div>
                                    <div class="display-6 fw-bold text-success">{{ $occupancyCounts['menetap'] }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <div class="small text-muted">{{ __('app.cash.kontrak_count') }}</div>
                                    <div class="display-6 fw-bold text-primary">{{ $occupancyCounts['kontrak'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-light border small mb-0">
                            <i class="bi bi-shield-lock me-1 text-success"></i>
                            Status Periode {{ $period }}:
                            <strong>{{ $summary['is_locked'] ? 'Terkunci & Terverifikasi' : 'Berjalan' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Buku Kas Umum ({{ $period }})</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('app.common.date') }}</th>
                                <th>{{ __('app.common.category') }}</th>
                                <th>{{ __('app.common.description') }}</th>
                                <th class="text-end">Masuk</th>
                                <th class="text-end">Keluar</th>
                                <th class="text-end">Saldo Berjalan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ledger['rows'] as $row)
                                @php $trx = $row['transaction']; @endphp
                                <tr>
                                    <td>{{ $trx->trx_date->format('d M Y') }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $trx->category?->name }}</span></td>
                                    <td>
                                        {{ $trx->household_id && $trx->category?->is_iuran ? 'Pembayaran ' . $trx->category->name : $trx->description }}
                                    </td>
                                    <td class="text-end text-success fw-semibold">
                                        {{ $trx->type === 'income' ? 'Rp ' . number_format($trx->amount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-end text-danger fw-semibold">
                                        {{ $trx->type === 'expense' ? 'Rp ' . number_format($trx->amount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-end fw-bold">Rp {{ number_format($row['running_balance'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">{{ __('app.common.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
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
@if($summary['expense_by_category']->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('publicExpenseChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: @json($summary['expense_by_category']->pluck('category_name')),
            datasets: [{
                data: @json($summary['expense_by_category']->pluck('total')),
                backgroundColor: ['#198754', '#0d6efd', '#ffc107', '#dc3545', '#6f42c1', '#20c997']
            }]
        }
    });
});
</script>
@endif
@endpush

