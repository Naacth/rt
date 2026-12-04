@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Dokumen & Formulir Layanan Warga</h2>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Unggah Dokumen Baru (Maks 5 MB: PDF, DOC/X, XLS/X, JPG/PNG)</h5>
                <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <div class="col-md-6"><input type="text" name="title" placeholder="Judul Dokumen (ID)" class="form-control form-control-sm" required></div>
                    <div class="col-md-6"><input type="text" name="title_en" placeholder="Document Title (EN)" class="form-control form-control-sm"></div>
                    <div class="col-md-4">
                        <select name="category_id" class="form-select form-select-sm" required>
                            @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><input type="text" name="version" value="1.0" placeholder="Versi" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><input type="file" name="file" class="form-control form-control-sm" required></div>
                    <div class="col-md-6"><textarea name="description" rows="2" placeholder="Deskripsi singkat" class="form-control form-control-sm"></textarea></div>
                    <div class="col-md-6"><textarea name="requirements" rows="2" placeholder="Syarat & langkah pengurusan" class="form-control form-control-sm"></textarea></div>
                    <div class="col-12"><button class="btn btn-sm btn-success" type="submit">Unggah Dokumen</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Tambah Kategori</h5>
                <form method="POST" action="{{ route('admin.documents.categories.store') }}" class="d-grid gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Kategori (ID)" class="form-control form-control-sm" required>
                    <input type="text" name="name_en" placeholder="Category Name (EN)" class="form-control form-control-sm">
                    <button class="btn btn-sm btn-outline-success">Tambah Kategori</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Daftar Dokumen</h5>
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
                <thead class="table-light"><tr><th>Judul</th><th>Kategori</th><th>Tipe / Versi</th><th>Unduhan</th><th>Status</th><th>Ganti Versi / Hapus</th></tr></thead>
                <tbody>
                    @foreach($documents as $doc)
                        <tr>
                            <td><strong>{{ $doc->title }}</strong><br><small class="text-muted">{{ $doc->formatted_size }}</small></td>
                            <td>{{ $doc->category?->name }}</td>
                            <td><span class="badge bg-light text-dark border text-uppercase">{{ $doc->file_type }}</span> v{{ $doc->version }}</td>
                            <td>{{ $doc->download_count }}</td>
                            <td><span class="badge {{ $doc->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $doc->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.documents.update', $doc->id) }}" enctype="multipart/form-data" class="d-flex flex-wrap gap-1 mb-1">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="category_id" value="{{ $doc->category_id }}">
                                    <input type="hidden" name="title" value="{{ $doc->title }}">
                                    <input type="text" name="version" value="{{ $doc->version }}" class="form-control form-control-sm" style="width: 60px;">
                                    <input type="file" name="file" class="form-control form-control-sm" style="width: 170px;">
                                    <div class="form-check form-switch align-self-center mx-1">
                                        <input type="checkbox" name="is_active" value="1" class="form-check-input" @checked($doc->is_active)>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.documents.destroy', $doc->id) }}" onsubmit="return confirm('Hapus dokumen?')">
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

