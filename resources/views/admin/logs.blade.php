@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">Log Aktivitas Sistem & Keuangan</h2>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead class="table-light"><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Subjek</th><th>Detail</th><th>IP</th></tr></thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td class="small text-muted">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="small fw-semibold">{{ $log->user?->name ?? 'System' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $log->action }}</span></td>
                            <td class="small">{{ class_basename((string) $log->subject_type) }} #{{ $log->subject_id }}</td>
                            <td class="small text-muted">{{ json_encode($log->properties) }}</td>
                            <td class="small text-muted">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</div>
@endsection

