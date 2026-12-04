@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Survei Warga</h2>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Buat Survei Baru</h5>
        <form method="POST" action="{{ route('admin.surveys.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="title" placeholder="Judul Survei (ID)" class="form-control form-control-sm" required></div>
            <div class="col-md-4"><input type="text" name="title_en" placeholder="Survey Title (EN)" class="form-control form-control-sm"></div>
            <div class="col-md-2 d-flex align-items-center"><div class="form-check"><input type="checkbox" name="is_active" value="1" checked class="form-check-input" id="sa"><label class="form-check-label small" for="sa">Aktif</label></div></div>
            <div class="col-md-2"><button class="btn btn-sm btn-success w-100">Buat Survei</button></div>
            <div class="col-12"><input type="text" name="description" placeholder="Deskripsi singkat" class="form-control form-control-sm"></div>
        </form>
    </div>
</div>

@foreach($surveys as $survey)
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0">{{ $survey->title }}</h5>
                <small class="text-muted">{{ $survey->questions_count }} pertanyaan · {{ $survey->responses_count }} respons</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.surveys.export', $survey->id) }}" class="btn btn-sm btn-outline-success">Ekspor Hasil CSV</a>
                <form method="POST" action="{{ route('admin.surveys.toggle', $survey->id) }}">@csrf<button class="btn btn-sm {{ $survey->is_active ? 'btn-success' : 'btn-secondary' }}">{{ $survey->is_active ? 'Aktif' : 'Nonaktif' }}</button></form>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.surveys.questions.store', $survey->id) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-4"><input type="text" name="question" placeholder="Pertanyaan baru..." class="form-control form-control-sm" required></div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="text">Teks</option>
                    <option value="choice">Pilihan</option>
                    <option value="rating">Rating 1-5</option>
                </select>
            </div>
            <div class="col-md-4"><input type="text" name="options_text" placeholder="Opsi pilihan pisah koma (jika Choice)" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-outline-success w-100">Tambah Soal</button></div>
        </form>

        <ul class="list-group list-group-flush small">
            @foreach($survey->questions as $q)
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span>{{ $loop->iteration }}. {{ $q->question }} <span class="badge bg-light text-dark border">{{ $q->type }}</span></span>
                    <span class="text-muted">{{ $q->answers->count() }} jawaban</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endforeach
@endsection

