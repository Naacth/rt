@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Data Lingkungan & Impor CSV</h2>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Buat Dataset Baru</h5>
        <form method="POST" action="{{ route('admin.datasets.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="name_id" placeholder="Nama Dataset (ID)" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><input type="text" name="name_en" placeholder="Dataset Name (EN)" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="text" name="unit" placeholder="Satuan (mm, kg)" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><button class="btn btn-sm btn-success w-100">Buat Dataset</button></div>
        </form>
    </div>
</div>

@foreach($datasets as $ds)
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">{{ $ds->name_id }} ({{ $ds->unit }})</h5>
                <small class="text-muted">Slug: {{ $ds->slug }}</small>
            </div>
            <form method="POST" action="{{ route('admin.datasets.import', $ds->id) }}" enctype="multipart/form-data" class="d-flex gap-1">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" class="form-control form-control-sm" required>
                <button class="btn btn-sm btn-outline-success text-nowrap">Impor CSV</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.datasets.entries.store', $ds->id) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-2"><input type="date" name="measured_at" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><input type="number" step="0.01" name="value" placeholder="Nilai" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><input type="text" name="location" placeholder="Lokasi" class="form-control form-control-sm"></div>
            <div class="col-md-3"><input type="text" name="note" placeholder="Catatan" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-success w-100">Tambah Entri</button></div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light"><tr><th>Tanggal</th><th>Nilai</th><th>Lokasi</th><th>Catatan</th><th></th></tr></thead>
                <tbody>
                    @foreach($ds->entries->take(10) as $entry)
                        <tr>
                            <td>{{ $entry->measured_at->format('d/m/Y') }}</td>
                            <td class="fw-semibold">{{ $entry->value }} {{ $ds->unit }}</td>
                            <td>{{ $entry->location }}</td>
                            <td class="small text-muted">{{ $entry->note }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.datasets.entries.destroy', $entry->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach
@endsection

