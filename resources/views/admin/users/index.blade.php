@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Kelola Pengguna & Peran (Super Admin)</h2>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Pengurus Baru</h5>
        <form method="POST" action="{{ route('admin.users.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3"><input type="text" name="name" placeholder="Nama" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><input type="email" name="email" placeholder="Email" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><input type="password" name="password" placeholder="Password (min 8)" class="form-control form-control-sm" required></div>
            <div class="col-md-2">
                <select name="role" class="form-select form-select-sm" required>
                    @foreach(\App\Models\User::ROLES as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-sm btn-success w-100">Tambah</button></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <table class="table table-sm align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Aktif</th><th>Perbarui</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <form method="POST" action="{{ route('admin.users.update', $u->id) }}">
                            @csrf @method('PUT')
                            <td><input type="text" name="name" value="{{ $u->name }}" class="form-control form-control-sm"></td>
                            <td class="small">{{ $u->email }}</td>
                            <td>
                                <select name="role" class="form-select form-select-sm">
                                    @foreach(\App\Models\User::ROLES as $key => $label)<option value="{{ $key }}" @selected($u->role === $key)>{{ $label }}</option>@endforeach
                                </select>
                            </td>
                            <td><input type="checkbox" name="is_active" value="1" @checked($u->is_active) class="form-check-input"></td>
                            <td><button class="btn btn-sm btn-outline-primary">Simpan</button></td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

