@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Halaman & Seksi Website</h2>

@foreach($pages as $page)
<div class="card border-0 shadow-sm rounded-3 mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.pages.update', $page->id) }}" class="row g-2">
            @csrf @method('PUT')
            <div class="col-md-4">
                <label class="form-label small fw-bold">Slug: <code>{{ $page->slug }}</code></label>
                <input type="text" name="title_id" value="{{ $page->title_id }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Judul (EN)</label>
                <input type="text" name="title_en" value="{{ $page->title_en }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="form-check"><input type="checkbox" name="is_active" value="1" @checked($page->is_active) class="form-check-input" id="p{{ $page->id }}"><label class="form-check-label small" for="p{{ $page->id }}">Aktif</label></div>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-sm btn-success w-100">Simpan</button>
            </div>
            <div class="col-md-6"><textarea name="body_id" rows="3" class="form-control form-control-sm" placeholder="Konten ID">{{ $page->body_id }}</textarea></div>
            <div class="col-md-6"><textarea name="body_en" rows="3" class="form-control form-control-sm" placeholder="Content EN">{{ $page->body_en }}</textarea></div>
        </form>
    </div>
</div>
@endforeach
@endsection

