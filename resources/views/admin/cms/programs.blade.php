@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Program & Mitra CSR</h2>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Tambah Program / Proyek</h5>
                <form method="POST" action="{{ route('admin.programs.store') }}" class="row g-2">
                    @csrf
                    <div class="col-md-6"><input type="text" name="title_id" placeholder="Judul Program (ID)" class="form-control form-control-sm" required></div>
                    <div class="col-md-6"><input type="text" name="title_en" placeholder="Program Title (EN)" class="form-control form-control-sm"></div>
                    <div class="col-md-4">
                        <select name="partner_id" class="form-select form-select-sm">
                            <option value="">-- Tanpa Mitra --</option>
                            @foreach($partners as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="active">Active</option>
                            <option value="planned">Planned</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-3"><input type="date" name="started_at" class="form-control form-control-sm"></div>
                    <div class="col-md-2 d-flex align-items-center"><div class="form-check"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="feat"><label class="form-check-label small" for="feat">Unggulan</label></div></div>
                    <div class="col-md-6"><textarea name="summary_id" rows="2" placeholder="Ringkasan (ID)" class="form-control form-control-sm"></textarea></div>
                    <div class="col-md-6"><textarea name="summary_en" rows="2" placeholder="Summary (EN)" class="form-control form-control-sm"></textarea></div>
                    <div class="col-md-6"><textarea name="content_id" rows="3" placeholder="Konten Lengkap (ID)" class="form-control form-control-sm"></textarea></div>
                    <div class="col-md-6"><textarea name="content_en" rows="3" placeholder="Full Content (EN)" class="form-control form-control-sm"></textarea></div>
                    <div class="col-12"><button class="btn btn-sm btn-success" type="submit">Simpan Program</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Tambah Mitra CSR</h5>
                <form method="POST" action="{{ route('admin.partners.store') }}" class="d-grid gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Mitra / Perusahaan" class="form-control form-control-sm" required>
                    <input type="url" name="website" placeholder="https://..." class="form-control form-control-sm">
                    <textarea name="description" rows="2" placeholder="Deskripsi dukungan" class="form-control form-control-sm"></textarea>
                    <button class="btn btn-sm btn-outline-success">Tambah Mitra</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Daftar Program</h5>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead class="table-light"><tr><th>Program</th><th>Mitra</th><th>Status</th><th>Unggulan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($programs as $prog)
                        <tr>
                            <td><strong>{{ $prog->title_id }}</strong><br><small class="text-muted">{{ $prog->slug }}</small></td>
                            <td>{{ $prog->partner?->name ?? '-' }}</td>
                            <td><span class="badge bg-success">{{ $prog->status }}</span></td>
                            <td>{{ $prog->is_featured ? 'Ya' : 'Tidak' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.programs.destroy', $prog->id) }}" onsubmit="return confirm('Hapus program?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

