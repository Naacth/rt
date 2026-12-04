@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-0">Buku Kas RT 05</h2>
        <small class="text-muted">Batas persetujuan Ketua RT untuk pengeluaran: Rp {{ number_format($threshold, 0, ',', '.') }}</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.cash.export', ['period' => $period, 'format' => 'xlsx']) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('admin.cash.export', ['period' => $period, 'format' => 'pdf']) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        @if(!$summary['is_locked'])
            <form method="POST" action="{{ route('admin.cash.lock') }}" onsubmit="return confirm('Kunci periode {{ $period }}? Transaksi periode terkunci tidak bisa ditambah atau diubah.')">
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <button class="btn btn-sm btn-dark" type="submit"><i class="bi bi-lock-fill me-1"></i>Kunci Periode {{ $period }}</button>
            </form>
        @else
            <span class="badge bg-dark align-self-center py-2 px-3"><i class="bi bi-lock-fill me-1"></i>Periode Terkunci</span>
        @endif
    </div>
</div>

<!-- Filter & Summary -->
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-3"><input type="month" name="period" value="{{ $period }}" class="form-control form-control-sm"></div>
    <div class="col-md-3">
        <select name="category_id" class="form-select form-select-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected($categoryId === $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="type" class="form-select form-select-sm">
            <option value="">Semua Jenis</option>
            <option value="income" @selected($type === 'income')>Pemasukan</option>
            <option value="expense" @selected($type === 'expense')>Pengeluaran</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-sm btn-success w-100" type="submit">Filter</button></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6"><div class="p-3 bg-white rounded-3 shadow-sm"><small class="text-muted">Saldo Awal</small><div class="h5 fw-bold mb-0">Rp {{ number_format($summary['opening_balance'], 0, ',', '.') }}</div></div></div>
    <div class="col-md-3 col-6"><div class="p-3 bg-white rounded-3 shadow-sm"><small class="text-muted">Pemasukan</small><div class="h5 fw-bold text-success mb-0">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</div></div></div>
    <div class="col-md-3 col-6"><div class="p-3 bg-white rounded-3 shadow-sm"><small class="text-muted">Pengeluaran</small><div class="h5 fw-bold text-danger mb-0">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</div></div></div>
    <div class="col-md-3 col-6"><div class="p-3 bg-success text-white rounded-3 shadow-sm"><small class="opacity-75">Saldo Akhir</small><div class="h5 fw-bold mb-0">Rp {{ number_format($summary['closing_balance'], 0, ',', '.') }}</div></div></div>
</div>

@if($pendingExpenses->isNotEmpty())
<div class="card border-warning shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold text-warning-emphasis mb-3"><i class="bi bi-hourglass-split me-2"></i>Pengeluaran Menunggu Persetujuan Ketua RT</h5>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Tanggal</th><th>Kategori</th><th>Penerima & Keterangan</th><th>Nominal</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($pendingExpenses as $p)
                        <tr>
                            <td>{{ $p->trx_date->format('d/m/Y') }}</td>
                            <td>{{ $p->category?->name }}</td>
                            <td><strong>{{ $p->recipient }}</strong> — {{ $p->description }}</td>
                            <td class="fw-bold text-danger">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                            <td>
                                @if(auth()->user()->canApproveCash())
                                    <div class="d-flex gap-1">
                                        <form method="POST" action="{{ route('admin.cash.transactions.approve', $p->id) }}">@csrf<button class="btn btn-xs btn-sm btn-success">Setujui</button></form>
                                        <form method="POST" action="{{ route('admin.cash.transactions.reject', $p->id) }}">@csrf<button class="btn btn-xs btn-sm btn-outline-danger">Tolak</button></form>
                                    </div>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu Ketua RT</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->canManageCash() && !$summary['is_locked'])
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Catat Pemasukan Lain / Pengeluaran</h5>
        <form method="POST" action="{{ route('admin.cash.transactions.store') }}" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-2">
                <label class="form-label small">Jenis</label>
                <select name="type" class="form-select form-select-sm" required>
                    <option value="expense">Pengeluaran</option>
                    <option value="income">Pemasukan Lain</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Kategori</label>
                <select name="category_id" class="form-select form-select-sm" required>
                    @foreach($categories as $c)<option value="{{ $c->id }}">[{{ $c->type }}] {{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Nominal (Rp)</label>
                <input type="number" name="amount" min="1" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tanggal</label>
                <input type="date" name="trx_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Metode</label>
                <select name="method" class="form-select form-select-sm"><option value="tunai">Tunai</option><option value="transfer">Transfer</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Penerima / Sumber</label>
                <input type="text" name="recipient" class="form-control form-control-sm" placeholder="Nama penerima/donatur">
            </div>
            <div class="col-md-5">
                <label class="form-label small">Keterangan</label>
                <input type="text" name="description" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Bukti Nota</label>
                <input type="file" name="receipt" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-sm btn-success w-100" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Jurnal Buku Kas ({{ $period }})</h5>
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
                <thead class="table-light"><tr><th>#</th><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Status</th><th class="text-end">Masuk</th><th class="text-end">Keluar</th><th class="text-end">Saldo</th><th>Koreksi</th></tr></thead>
                <tbody>
                    @forelse($ledger['rows'] as $row)
                        @php $t = $row['transaction']; @endphp
                        <tr>
                            <td>{{ $t->id }}</td>
                            <td>{{ $t->trx_date->format('d/m/Y') }}</td>
                            <td>{{ $t->category?->name }}</td>
                            <td>
                                {{ $t->description }}
                                @if($t->household) <span class="badge bg-light text-dark border">{{ $t->household->address_label }}</span>@endif
                                @if($t->receipt_path) <a href="{{ asset($t->receipt_path) }}" target="_blank" class="small ms-1">[Nota]</a>@endif
                            </td>
                            <td>
                                <span class="badge {{ $t->status === 'approved' ? 'bg-success' : ($t->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $t->status }}</span>
                            </td>
                            <td class="text-end text-success">{{ $t->type === 'income' ? 'Rp '.number_format($t->amount, 0, ',', '.') : '-' }}</td>
                            <td class="text-end text-danger">{{ $t->type === 'expense' ? 'Rp '.number_format($t->amount, 0, ',', '.') : '-' }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($row['running_balance'], 0, ',', '.') }}</td>
                            <td>
                                @if(auth()->user()->canManageCash() && $t->status === 'approved' && !$t->reversed_of_id && $t->reversals->isEmpty())
                                    <form method="POST" action="{{ route('admin.cash.transactions.reverse', $t->id) }}" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="reason" placeholder="Alasan koreksi" class="form-control form-control-sm" style="width: 110px;" required>
                                        <button class="btn btn-sm btn-outline-warning" title="Buat transaksi pembalik">Balik</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted">Belum ada transaksi di periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

