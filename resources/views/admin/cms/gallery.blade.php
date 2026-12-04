@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Galeri Kegiatan</h2>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Unggah Foto (Multi-Upload)</h5>
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="title" placeholder="Judul Kegiatan" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><input type="text" name="album" value="Lingkungan" placeholder="Album" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><input type="date" name="taken_at" value="{{ now()->toDateString() }}" class="form-control form-control-sm"></div>
            <div class="col-md-3"><input type="file" name="images[]" multiple accept="image/*" class="form-control form-control-sm" required></div>
            <div class="col-md-5"><input type="text" name="caption_id" placeholder="Keterangan (ID)" class="form-control form-control-sm"></div>
            <div class="col-md-5"><input type="text" name="caption_en" placeholder="Caption (EN)" class="form-control form-control-sm"></div>
            <div class="col-md-2 d-flex align-items-center justify-content-between">
                <div class="form-check"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="gf"><label class="form-check-label small" for="gf">Beranda</label></div>
                <button class="btn btn-sm btn-success">Unggah</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @foreach($items as $item)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <span class="badge bg-success-subtle text-success mb-1">{{ $item->album }}</span>
                    <h6 class="fw-bold mb-1">{{ $item->title }}</h6>
                    <p class="small text-muted mb-2">{{ $item->caption_id }}</p>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $item->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

