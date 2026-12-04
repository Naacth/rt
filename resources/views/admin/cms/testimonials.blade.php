@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Testimoni</h2>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="text" name="name" placeholder="Nama" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><input type="text" name="role" placeholder="Peran (Warga/Mitra)" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="number" name="rating" value="5" min="1" max="5" class="form-control form-control-sm"></div>
            <div class="col-md-2 d-flex align-items-center"><div class="form-check"><input type="checkbox" name="is_published" value="1" checked class="form-check-input" id="tp"><label class="form-check-label small" for="tp">Terbitkan</label></div></div>
            <div class="col-md-6"><textarea name="content_id" rows="2" placeholder="Testimoni (ID)" class="form-control form-control-sm" required></textarea></div>
            <div class="col-md-6"><textarea name="content_en" rows="2" placeholder="Testimonial (EN)" class="form-control form-control-sm"></textarea></div>
            <div class="col-12"><button class="btn btn-sm btn-success">Tambah Testimoni</button></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <table class="table table-sm align-middle">
            <thead><tr><th>Nama</th><th>Testimoni</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($testimonials as $t)
                    <tr>
                        <td><strong>{{ $t->name }}</strong><br><small class="text-muted">{{ $t->role }}</small></td>
                        <td class="small">{{ $t->content_id }}</td>
                        <td><span class="badge {{ $t->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $t->is_published ? 'Terbit' : 'Tersembunyi' }}</span></td>
                        <td class="d-flex gap-1">
                            <form method="POST" action="{{ route('admin.testimonials.toggle', $t->id) }}">@csrf<button class="btn btn-sm btn-outline-primary">Toggle</button></form>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $t->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

