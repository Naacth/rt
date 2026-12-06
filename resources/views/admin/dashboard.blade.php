@extends('layouts.admin')

@section('title', 'Dashboard Pengurus — RT 05 Villa Balaraja')
@section('page_title', 'Dashboard Pengurus')
@section('page_subtitle', 'Ringkasan operasional website, kas RT, dan layanan warga')

@section('content')
<div class="d-none d-lg-block mb-4">
    <h2 class="fw-bold mb-1">Dashboard Pengurus</h2>
    <p class="text-muted mb-0">Ringkasan operasional website, kas RT, dan layanan warga</p>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-green">
            <div class="badge-icon bg-green"><i class="bi bi-cash-coin"></i></div>
            <div class="label">Saldo Kas ({{ $cashSummary['period'] }})</div>
            <span class="value">Rp {{ number_format($cashSummary['closing_balance'], 0, ',', '.') }}</span>
            @if($cashSummary['is_locked'])
                <span class="trend up"><i class="bi bi-lock-fill me-1"></i> Periode terkunci</span>
            @else
                <span class="trend up"><i class="bi bi-arrow-up-right me-1"></i> Buka untuk transaksi</span>
            @endif
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-blue">
            <div class="badge-icon bg-blue"><i class="bi bi-house-door"></i></div>
            <div class="label">Warga Menetap / Kontrak</div>
            <span class="value">{{ $stats['households_menetap'] }} / {{ $stats['households_kontrak'] }}</span>
            @if($stats['expiring_tenancies'] > 0)
                <span class="trend down"><i class="bi bi-clock me-1"></i> {{ $stats['expiring_tenancies'] }} kontrak hampir habis</span>
            @else
                <span class="trend up"><i class="bi bi-check2 me-1"></i> Semua kontrak aman</span>
            @endif
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-orange">
            <div class="badge-icon bg-orange"><i class="bi bi-envelope"></i></div>
            <div class="label">Pesan Masuk Baru</div>
            <span class="value">{{ $stats['new_messages'] }}</span>
            <span class="trend up"><i class="bi bi-reply me-1"></i> Siap dibalas</span>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-purple">
            <div class="badge-icon bg-purple"><i class="bi bi-hourglass-split"></i></div>
            <div class="label">Pengeluaran Menunggu Approval</div>
            <span class="value">{{ $stats['pending_expenses'] }}</span>
            <span class="trend {{ $stats['pending_expenses'] > 0 ? 'down' : 'up' }}">
                @if($stats['pending_expenses'] > 0)
                    <i class="bi bi-exclamation me-1"></i> Butuh persetujuan Ketua RT
                @else
                    <i class="bi bi-check me-1"></i> Tidak ada yang pending
                @endif
            </span>
        </div>
    </div>
</div>

<!-- Second Row Stats -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="p-3 bg-white rounded-3 shadow-sm border">
            <div class="small text-muted">Program & CSR</div>
            <div class="h4 fw-bold mb-1 text-success">{{ $stats['programs'] }}</div>
            <small class="text-muted">Program aktif di website</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="p-3 bg-white rounded-3 shadow-sm border">
            <div class="small text-muted">Foto Galeri</div>
            <div class="h4 fw-bold mb-1 text-primary">{{ $stats['galleries'] }}</div>
            <small class="text-muted">Foto kegiatan RT</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="p-3 bg-white rounded-3 shadow-sm border">
            <div class="small text-muted">Dokumen Warga</div>
            <div class="h4 fw-bold mb-1 text-info">{{ $stats['documents'] }}</div>
            <small class="text-muted">Dokumen unduh publik</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="p-3 bg-white rounded-3 shadow-sm border">
            <div class="small text-muted">Respons Survei</div>
            <div class="h4 fw-bold mb-1 text-warning">{{ $stats['survey_responses'] }}</div>
            <small class="text-muted">Jawaban survei warga</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Quick Actions & Pending -->
    <div class="col-lg-8">
        <div class="rt-card">
            <div class="rt-card-header">
                <h5><i class="bi bi-lightning-charge text-success"></i> Aksi Cepat</h5>
            </div>
            <div class="rt-card-body">
                <div class="row g-3">
                    <div class="col-md-4 col-6">
                        <a href="{{ route('admin.cash.invoices') }}" class="d-block text-decoration-none">
                            <div class="p-3 bg-white rounded border text-center shadow-sm hover-lift transition-all duration-200">
                                <i class="bi bi-calendar-event text-success fs-4 mb-2 d-block"></i>
                                <div class="small text-muted">Tagihan & Iuran</div>
                                <div class="fw-semibold mt-1">Kelola Tagihan</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-6">
                        <a href="{{ route('admin.cash.index') }}" class="d-block text-decoration-none">
                            <div class="p-3 bg-white rounded border text-center shadow-sm hover-lift transition-all duration-200">
                                <i class="bi bi-journal-text text-primary fs-4 mb-2 d-block"></i>
                                <div class="small text-muted">Transaksi Kas</div>
                                <div class="fw-semibold mt-1">Buku Kas</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-6">
                        <a href="{{ route('admin.documents.index') }}" class="d-block text-decoration-none">
                            <div class="p-3 bg-white rounded border text-center shadow-sm hover-lift transition-all duration-200">
                                <i class="bi bi-file-earmark-text text-info fs-4 mb-2 d-block"></i>
                                <div class="small text-muted">Dokumen Warga</div>
                                <div class="fw-semibold mt-1">Layanan Dokumen</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-6">
                        <a href="{{ route('admin.messages.index') }}" class="d-block text-decoration-none">
                            <div class="p-3 bg-white rounded border text-center shadow-sm hover-lift transition-all duration-200">
                                <i class="bi bi-envelope text-warning fs-4 mb-2 d-block"></i>
                                <div class="small text-muted">Pesan Masuk</div>
                                <div class="fw-semibold mt-1">Kontak Warga</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-6">
                        <a href="{{ route('admin.programs.index') }}" class="d-block text-decoration-none">
                            <div class="p-3 bg-white rounded border text-center shadow-sm hover-lift transition-all duration-200">
                                <i class="bi bi-kanban text-success fs-4 mb-2 d-block"></i>
                                <div class="small text-muted">Program & CSR</div>
                                <div class="fw-semibold mt-1">Kelola Program</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-6">
                        <a href="{{ route('admin.gallery.index') }}" class="d-block text-decoration-none">
                            <div class="p-3 bg-white rounded border text-center shadow-sm hover-lift transition-all duration-200">
                                <i class="bi bi-images text-purple fs-4 mb-2 d-block"></i>
                                <div class="small text-muted">Galeri Foto</div>
                                <div class="fw-semibold mt-1">Kelola Galeri</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Expenses -->
        @if($pendingExpenses->isNotEmpty())
        <div class="rt-card mt-4">
            <div class="rt-card-header">
                <h5><i class="bi bi-hourglass-split text-warning"></i> Pengeluaran Menunggu Persetujuan</h5>
                <a href="{{ route('admin.cash.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="rt-card-body p-0">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr><th>Tanggal</th><th>Kategori</th><th>Penerima & Keterangan</th><th class="text-end">Nominal</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($pendingExpenses as $p)
                        <tr>
                            <td>{{ $p->trx_date->format('d/m/Y') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $p->category?->name }}</span></td>
                            <td><strong>{{ $p->recipient }}</strong> — <span class="text-muted small">{{ \Str::limit($p->description, 40) }}</span></td>
                            <td class="text-end fw-bold text-danger">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                            <td class="text-end">
                                @if(auth()->user()->canApproveCash())
                                    <form method="POST" action="{{ route('admin.cash.transactions.approve', $p->id) }}" class="d-inline me-1">
                                        @csrf
                                        <button class="btn btn-xs btn-sm btn-success" title="Setujui"><i class="bi bi-check"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.cash.transactions.reject', $p->id) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-xs btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x"></i></button>
                                    </form>
                                @else
                                    <span class="badge bg-warning text-dark">Ketua RT</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <!-- Right: Cash Summary & Recent Logs -->
    <div class="col-lg-4">
        <!-- Cash Summary Card -->
        <div class="rt-card">
            <div class="rt-card-header">
                <h5><i class="bi bi-wallet2 text-success"></i> Ringkasan Kas Periode Ini</h5>
            </div>
            <div class="rt-card-body">
                <div class="d-flex justify-content-between mb-3 p-3 bg-light rounded border">
                    <span class="text-muted small">Saldo Awal</span>
                    <span class="fw-semibold">Rp {{ number_format($cashSummary['opening_balance'], 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 p-3 bg-success text-white rounded border">
                    <span class="text-success-opacity small">Saldo Akhir</span>
                    <span class="fw-bold">Rp {{ number_format($cashSummary['closing_balance'], 0, ',', '.') }}</span>
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.cash.index', ['period' => $cashSummary['period']]) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-journal-text me-1"></i> Lihat Buku Kas Lengkap</a>
                    <a href="{{ route('admin.cash.export', ['period' => $cashSummary['period'], 'format' => 'xlsx']) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
                </div>
                @if(!$cashSummary['is_locked'])
                    <div class="mt-3 p-3 bg-warning bg-opacity-10 rounded border border-warning">
                        <small class="text-warning">Periode masih terbuka untuk transaksi baru.</small>
                    </div>
                @else
                    <div class="mt-3 p-3 bg-dark text-white rounded border border-dark">
                        <small>Periode sudah dikunci. Tidak dapat ditambah atau diubah.</small>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Activity Logs -->
        <div class="rt-card mt-4">
            <div class="rt-card-header">
                <h5><i class="bi bi-clock-history text-info"></i> Aktivitas Terbaru</h5>
            </div>
            <div class="rt-card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentLogs as $log)
                        <div class="list-group-item border-0 p-3 log-row">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold text-dark">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-muted small">{{ $log->action }}</div>
                                    @if($log->properties)
                                        <div class="text-muted smaller">{{ json_encode($log->properties) }}</div>
                                    @endif
                                </div>
                                <div class="text-muted small">{{ $log->created_at?->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item border-0 p-3 text-center text-muted">
                            Belum ada aktivitas tercatat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    .hover-lift:hover { transform: translateY(-3px); }
    .smaller { font-size: .75rem; }
    .text-success-opacity { opacity: .9; }
</style>
<script>
// Optional: add subtle hover effect to cards
document.querySelectorAll('.rt-card').forEach(function(card){
    card.addEventListener('mouseenter', function(){ this.style.boxShadow='0 8px 24px rgba(0,0,0,.08)'; });
    card.addEventListener('mouseleave', function(){ this.style.boxShadow='0 2px 8px rgba(0,0,0,.03)'; });
});
</script>
@endpush