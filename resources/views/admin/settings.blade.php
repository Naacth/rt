@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Pengaturan Situs & Rekening Donasi / Kas</h2>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
            @csrf @method('PUT')
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama Organisasi</label><input type="text" name="org_name" value="{{ $settings['org_name'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Wilayah (RW/Desa/Kecamatan)</label><input type="text" name="org_area" value="{{ $settings['org_area'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Slogan (ID)</label><input type="text" name="tagline_id" value="{{ $settings['tagline_id'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tagline (EN)</label><input type="text" name="tagline_en" value="{{ $settings['tagline_en'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Hero Title (ID)</label><input type="text" name="hero_title_id" value="{{ $settings['hero_title_id'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Hero Title (EN)</label><input type="text" name="hero_title_en" value="{{ $settings['hero_title_en'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Email Resmi</label><input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Telepon / WA</label><input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Batas Approval Pengeluaran (Rp)</label><input type="number" name="expense_approval_threshold" value="{{ $settings['expense_approval_threshold'] ?? 500000 }}" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Alamat Sekretariat</label><input type="text" name="contact_address" value="{{ $settings['contact_address'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Bank Donasi / CSR</label><input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Nomor Rekening</label><input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Atas Nama</label><input type="text" name="bank_account_holder" value="{{ $settings['bank_account_holder'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-12"><button class="btn btn-success" type="submit">Simpan Pengaturan</button></div>
        </form>
    </div>
</div>
@endsection

