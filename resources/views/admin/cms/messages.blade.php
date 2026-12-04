@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Pesan Masuk Warga & Mitra</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.messages.export') }}" class="btn btn-sm btn-outline-success">Ekspor CSV</a>
    </div>
</div>

<div class="btn-group btn-group-sm mb-3">
    <a href="{{ route('admin.messages.index') }}" class="btn {{ !$status ? 'btn-success' : 'btn-outline-success' }}">Semua</a>
    <a href="{{ route('admin.messages.index', ['status' => 'new']) }}" class="btn {{ $status === 'new' ? 'btn-success' : 'btn-outline-success' }}">Baru</a>
    <a href="{{ route('admin.messages.index', ['status' => 'read']) }}" class="btn {{ $status === 'read' ? 'btn-success' : 'btn-outline-success' }}">Dibaca</a>
    <a href="{{ route('admin.messages.index', ['status' => 'replied']) }}" class="btn {{ $status === 'replied' ? 'btn-success' : 'btn-outline-success' }}">Dibalas</a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Pengirim</th><th>Pesan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($messages as $m)
                        <tr>
                            <td class="small text-muted">{{ $m->created_at?->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $m->name }}</strong><br><small>{{ $m->email }} · {{ $m->phone }}</small></td>
                            <td class="small">{{ $m->message }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.messages.status', $m->id) }}" class="d-flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="new" @selected($m->status === 'new')>Baru</option>
                                        <option value="read" @selected($m->status === 'read')>Dibaca</option>
                                        <option value="replied" @selected($m->status === 'replied')>Dibalas</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.messages.destroy', $m->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $messages->links() }}
    </div>
</div>
@endsection

