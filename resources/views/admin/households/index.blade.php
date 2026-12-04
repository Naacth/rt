@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-0">
            {{ $occupancy === 'kontrak' ? 'Daftar Warga Kontrak (Penyewa)' : 'Daftar Warga Menetap (Rumah Sendiri)' }}
        </h2>
        <div class="btn-group btn-group-sm mt-2">
            <a href="{{ route('admin.households.menetap') }}" class="btn {{ $occupancy === 'menetap' ? 'btn-success' : 'btn-outline-success' }}">Warga Menetap</a>
            <a href="{{ route('admin.households.kontrak') }}" class="btn {{ $occupancy === 'kontrak' ? 'btn-success' : 'btn-outline-success' }}">Warga Kontrak</a>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.households.export', ['occupancy' => $occupancy, 'format' => 'xlsx']) }}" class="btn btn-sm btn-outline-success">Ekspor Excel</a>
        <a href="{{ route('admin.households.export', ['occupancy' => $occupancy, 'format' => 'pdf']) }}" class="btn btn-sm btn-outline-danger">Ekspor PDF</a>
    </div>
</div>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4"><input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama, blok, nomor rumah..."></div>
    <div class="col-md-3">
        <select name="block" class="form-select form-select-sm">
            <option value="">Semua Blok</option>
            @foreach($blocks as $b)<option value="{{ $b }}" @selected($block === $b)>Blok {{ $b }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-sm btn-success w-100">Filter</button></div>
</form>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    @if($occupancy === 'kontrak')
                        <tr><th>Blok/No</th><th>Penyewa & Kontak</th><th>Pemilik Rumah</th><th>Periode Kontrak</th><th>Status</th><th>Pindah ke Menetap</th></tr>
                    @else
                        <tr><th>Blok/No</th><th>Kepala Keluarga</th><th>Anggota</th><th>Kontak</th><th>Mulai Tinggal</th><th>Pindah ke Kontrak</th></tr>
                    @endif
                </thead>
                <tbody>
                    @forelse($households as $h)
                        @if($occupancy === 'kontrak')
                            @php $t = $h->activeTenancy; @endphp
                            <tr class="{{ $t?->status === 'expiring' ? 'table-warning' : '' }}">
                                <td class="fw-bold">{{ $h->address_label }}</td>
                                <td>{{ $t?->tenant_name ?? $h->head_name }}<br><small class="text-muted">{{ $t?->tenant_phone ?? $h->phone }}</small></td>
                                <td>{{ $t?->owner_name ?? '-' }}<br><small class="text-muted">{{ $t?->owner_phone ?? '' }}</small></td>
                                <td class="small">{{ $t?->start_date?->format('d/m/Y') ?? '-' }} s/d {{ $t?->end_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    @if($t?->status === 'expiring')
                                        <span class="badge bg-danger">Hampir Habis (&lt;30 hari)</span>
                                    @elseif($t?->status === 'ended')
                                        <span class="badge bg-secondary">Berakhir</span>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.households.occupancy', $h->id) }}">
                                        @csrf
                                        <input type="hidden" name="occupancy_status" value="menetap">
                                        <button class="btn btn-sm btn-outline-primary">Jadikan Menetap</button>
                                    </form>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td class="fw-bold">{{ $h->address_label }}</td>
                                <td>{{ $h->head_name }}</td>
                                <td>{{ $h->family_members }} org</td>
                                <td>{{ $h->phone ?? '-' }}</td>
                                <td>{{ $h->move_in_date?->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.households.occupancy', $h->id) }}" class="d-flex gap-1">
                                        @csrf
                                        <input type="hidden" name="occupancy_status" value="kontrak">
                                        <input type="text" name="tenant_name" placeholder="Nama penyewa" class="form-control form-control-sm" style="width: 130px;" required>
                                        <input type="text" name="owner_name" value="{{ $h->head_name }}" class="d-none">
                                        <input type="date" name="end_date" class="form-control form-control-sm" style="width: 130px;">
                                        <button class="btn btn-sm btn-outline-warning text-nowrap">Pindah Kontrak</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data rumah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Data Rumah ({{ ucfirst($occupancy) }})</h5>
        <form method="POST" action="{{ route('admin.households.store') }}" class="row g-2">
            @csrf
            <input type="hidden" name="occupancy_status" value="{{ $occupancy }}">
            <div class="col-md-1"><input type="text" name="block" placeholder="Blok" class="form-control form-control-sm" required></div>
            <div class="col-md-1"><input type="text" name="house_number" placeholder="No" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><input type="text" name="head_name" placeholder="Nama Kepala Keluarga / Penyewa" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><input type="text" name="phone" placeholder="Telepon/WA" class="form-control form-control-sm"></div>
            <div class="col-md-1"><input type="number" name="family_members" value="2" min="1" class="form-control form-control-sm" required></div>
            @if($occupancy === 'kontrak')
                <div class="col-md-2"><input type="text" name="owner_name" placeholder="Nama Pemilik" class="form-control form-control-sm" required></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control form-control-sm" title="Akhir Kontrak"></div>
            @else
                <div class="col-md-2"><input type="date" name="move_in_date" class="form-control form-control-sm"></div>
            @endif
            <div class="col-md-2"><button class="btn btn-sm btn-success w-100" type="submit">Simpan Rumah</button></div>
        </form>
    </div>
</div>
@endsection

