@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Galeri Kegiatan</h2>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-1">Unggah Kegiatan &amp; Foto (Bisa Lebih dari 1 Foto)</h5>
        <p class="small text-muted mb-3">Pilih satu atau beberapa foto sekaligus untuk satu kegiatan. Foto pertama akan tampil sebagai sampul di halaman depan, dan foto lainnya muncul saat detail kegiatan dibuka.</p>
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="title" placeholder="Judul Kegiatan" class="form-control form-control-sm" value="{{ old('title') }}" required></div>
            <div class="col-md-3"><input type="text" name="album" value="{{ old('album', 'Lingkungan') }}" placeholder="Album" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><input type="date" name="taken_at" value="{{ old('taken_at', now()->toDateString()) }}" class="form-control form-control-sm"></div>
            <div class="col-md-3"><input type="file" name="images[]" multiple accept="image/*" class="form-control form-control-sm" required></div>
            <div class="col-md-5"><input type="text" name="caption_id" placeholder="Keterangan (ID)" class="form-control form-control-sm" value="{{ old('caption_id') }}"></div>
            <div class="col-md-5"><input type="text" name="caption_en" placeholder="Caption (EN)" class="form-control form-control-sm" value="{{ old('caption_en') }}"></div>
            <div class="col-md-2 d-flex align-items-center justify-content-between">
                <div class="form-check"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="gf" @checked(old('is_featured', true))><label class="form-check-label small" for="gf">Beranda</label></div>
                <button class="btn btn-sm btn-success" type="submit">Unggah</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @foreach($items as $item)
        @php $photos = $item->allPhotos(); @endphp
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="position-relative">
                    <img src="{{ asset($item->coverImage()) }}" alt="{{ $item->title }}" class="card-img-top rounded-top-3" style="height: 180px; object-fit: cover;">
                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-2">
                        <i class="bi bi-images me-1"></i>{{ $photos->count() }} Foto
                    </span>
                    @if($item->is_featured)
                        <span class="badge bg-success position-absolute top-0 start-0 m-2">Beranda</span>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-success-subtle text-success">{{ $item->album }}</span>
                        <small class="text-muted">{{ $item->taken_at?->format('d M Y') }}</small>
                    </div>
                    <h6 class="fw-bold mb-1">{{ $item->title }}</h6>
                    <p class="small text-muted mb-2">{{ $item->caption_id }}</p>

                    @if($photos->count() > 1)
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach($photos->take(4) as $thumb)
                                <img src="{{ asset($thumb->image_path) }}" alt="{{ $item->title }}" class="rounded border" style="width: 44px; height: 44px; object-fit: cover;">
                            @endforeach
                            @if($photos->count() > 4)
                                <span class="d-inline-flex align-items-center justify-content-center rounded border bg-light text-muted small fw-semibold" style="width: 44px; height: 44px;">+{{ $photos->count() - 4 }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="mt-auto d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#managePhotosModal{{ $item->id }}">
                            <i class="bi bi-images me-1"></i>Kelola Foto ({{ $photos->count() }})
                        </button>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $item->id) }}" onsubmit="return confirm('Hapus kegiatan ini beserta semua fotonya?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Kelola Foto Kegiatan -->
        <div class="modal fade" id="managePhotosModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content rounded-4">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title fw-bold mb-0">{{ $item->title }}</h5>
                            <small class="text-muted">{{ $item->album }} · {{ $photos->count() }} foto</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('admin.gallery.photos.store', $item->id) }}" enctype="multipart/form-data" class="row g-2 align-items-center mb-4 p-3 bg-light rounded-3 border">
                            @csrf
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold mb-1">Tambah Foto Lain ke Kegiatan Ini</label>
                                <input type="file" name="images[]" multiple accept="image/*" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4 d-grid align-self-end">
                                <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah Foto</button>
                            </div>
                        </form>

                        <div class="row g-3">
                            @foreach($photos as $idx => $photo)
                                <div class="col-md-4 col-6">
                                    <div class="border rounded-3 overflow-hidden position-relative bg-white shadow-sm">
                                        <img src="{{ asset($photo->image_path) }}" alt="{{ $item->title }}" class="w-100" style="height: 140px; object-fit: cover;">
                                        @if($idx === 0)
                                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Sampul</span>
                                        @endif
                                        @if($photo->id && $photos->count() > 1)
                                            <form method="POST" action="{{ route('admin.gallery.photos.destroy', [$item->id, $photo->id]) }}" class="position-absolute top-0 end-0 m-2" onsubmit="return confirm('Hapus foto ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger py-0 px-2" title="Hapus foto"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
