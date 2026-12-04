@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="fw-bold mb-0">Tagihan Iuran, Pembayaran & Tunggakan</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.cash.export', ['type' => 'arrears', 'period' => $period, 'format' => 'xlsx']) }}" class="btn btn-sm btn-outline-success">Ekspor Tunggakan Excel</a>
        <a href="{{ route('admin.cash.export', ['type' => 'arrears', 'period' => $period, 'format' => 'pdf']) }}" class="btn btn-sm btn-outline-danger">Ekspor Tunggakan PDF</a>
        @if(auth()->user()->canManageCash())
            <form method="POST" action="{{ route('admin.cash.invoices.generate') }}" class="d-flex gap-1">
                @csrf
                <input type="month" name="period" value="{{ $period }}" class="form-control form-control-sm">
                <button class="btn btn-sm btn-success text-nowrap" type="submit">Buat Tagihan Bulan Ini</button>
            </form>
        @endif
    </div>
</div>

@if(auth()->user()->canManageCash())
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Catat Pembayaran Iuran Warga (Auto-Alokasi Multi Bulan)</h5>
        <form method="POST" action="{{ route('admin.cash.payments.store') }}" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-3">
                <label class="form-label small">Rumah / Kepala Keluarga</label>
                <select name="household_id" class="form-select form-select-sm" required>
                    @foreach($households as $h)
                        <option value="{{ $h->id }}">{{ $h->address_label }} — {{ $h->head_name }} ({{ $h->occupancy_status }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Nominal Bayar (Rp)</label>
                <input type="number" name="amount" min="1000" step="1000" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tanggal Bayar</label>
                <input type="date" name="trx_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Metode</label>
                <select name="method" class="form-select form-select-sm"><option value="tunai">Tunai</option><option value="transfer">Transfer</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Bukti & Keterangan</label>
                <input type="text" name="description" class="form-control form-control-sm" placeholder="Catatan opsional">
            </div>
            <div class="col-md-3">
                <input type="file" name="receipt" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-success w-100" type="submit">Catat Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Daftar Tagihan ({{ $period }})</h5>
                    <form method="GET" class="d-flex gap-1">
                        <input type="month" name="period" value="{{ $period }}" class="form-control form-control-sm">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="unpaid" @selected($status === 'unpaid')>Belum Bayar</option>
                            <option value="partial" @selected($status === 'partial')>Sebagian</option>
                            <option value="paid" @selected($status === 'paid')>Lunas</option>
                        </select>
                        <button class="btn btn-sm btn-outline-success">Filter</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light"><tr><th>Rumah</th><th>Jenis Iuran</th><th class="text-end">Tagihan</th><th class="text-end">Dibayar</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($invoices as $inv)
                                <tr>
                                    <td><strong>{{ $inv->household?->address_label }}</strong><br><small class="text-muted">{{ $inv->household?->head_name }}</small></td>
                                    <td>{{ $inv->feeRate?->category?->name }}</td>
                                    <td class="text-end">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($inv->paid_amount, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ $inv->status === 'paid' ? 'bg-success' : ($inv->status === 'partial' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $inv->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada tagihan periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Rekap Tunggakan & Pengingat WhatsApp</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light"><tr><th>Rumah</th><th>Tunggakan</th><th>WA</th></tr></thead>
                        <tbody>
                            @forelse($arrears as $arr)
                                @php
                                    $phone = preg_replace('/^0/', '62', preg_replace('/\D/', '', $arr['household']->phone ?? ''));
                                    $waText = urlencode("Yth. {$arr['household']->head_name} ({$arr['household']->address_label}), pengingat iuran RT 05 periode {$arr['periods']->implode(', ')} sebesar Rp ".number_format($arr['unpaid_total'], 0, ',', '.').". Terima kasih.");
                                @endphp
                                <tr>
                                    <td><strong>{{ $arr['household']->address_label }}</strong><br><small>{{ $arr['household']->head_name }} ({{ $arr['periods']->implode(', ') }})</small></td>
                                    <td class="fw-bold text-danger">Rp {{ number_format($arr['unpaid_total'], 0, ',', '.') }}</td>
                                    <td>
                                        @if($phone)
                                            <a href="https://wa.me/{{ $phone }}?text={{ $waText }}" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-whatsapp"></i></a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada tunggakan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Tarif Iuran Aktif</h6>
                <ul class="list-group list-group-flush small mb-3">
                    @foreach($rates as $rate)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>{{ $rate->category?->name }} ({{ $rate->occupancy_status ?? 'Semua' }})</span>
                            <strong>Rp {{ number_format($rate->amount, 0, ',', '.') }}</strong>
                        </li>
                    @endforeach
                </ul>
                @if(auth()->user()->canManageCash())
                <form method="POST" action="{{ route('admin.cash.rates.store') }}" class="row g-2">
                    @csrf
                    <div class="col-6">
                        <select name="category_id" class="form-select form-select-sm" required>
                            @foreach($incomeCategories as $ic)<option value="{{ $ic->id }}">{{ $ic->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-6"><input type="number" name="amount" placeholder="Nominal" class="form-control form-control-sm" required></div>
                    <div class="col-6">
                        <select name="occupancy_status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="menetap">Menetap</option>
                            <option value="kontrak">Kontrak</option>
                        </select>
                    </div>
                    <div class="col-6"><input type="date" name="effective_from" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required></div>
                    <div class="col-12"><button class="btn btn-sm btn-outline-success w-100">Tambah Tarif</button></div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

