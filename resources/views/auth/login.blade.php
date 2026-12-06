@extends('layouts.public')

@section('title', 'Login Pengurus — RT 05 Villa Balaraja')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4 hero-animate">
                    <div class="d-flex justify-content-center mb-3"><span class="brand-mark"><i class="bi bi-tree-fill"></i></span></div>
                    <h1 class="section-title h3 mb-1">Masuk Pengurus</h1>
                    <p class="small text-muted mb-0">Panel RT 05 Villa Balaraja</p>
                </div>
                <div class="card card-rt">
                    <div class="card-body p-4 p-lg-5">
                        <p class="small text-muted mb-4">Khusus Super Admin, Pengurus/Admin, Bendahara, dan Ketua RT.</p>

                        @if($errors->any())
                            <div class="alert alert-danger small">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required autofocus value="{{ old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>
                            <button type="submit" class="btn btn-success btn-rt w-100 py-2">Masuk ke Panel Admin</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

