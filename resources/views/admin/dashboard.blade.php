@extends('layouts.app')
@section('title', 'Dashboard Admin - Siandalan')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Administrasi</h1>
    <p class="page-subtitle">Dinas Perhubungan Provinsi Sulawesi Tengah &bull; Sistem Andalalin</p>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#eff6ff;"><i class="bi bi-folder2-open" style="color:#3b82f6;"></i></div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Pengajuan</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#eff6ff;"><i class="bi bi-send-fill" style="color:#2563eb;"></i></div>
            <div class="stat-value" style="color:#2563eb;">{{ $stats['diajukan'] }}</div>
            <div class="stat-label">Diajukan</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#f0fdf4;"><i class="bi bi-patch-check-fill" style="color:#16a34a;"></i></div>
            <div class="stat-value" style="color:#16a34a;">{{ $stats['diverifikasi'] }}</div>
            <div class="stat-label">Diverifikasi</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#fff7ed;"><i class="bi bi-clipboard2-data-fill" style="color:#d97706;"></i></div>
            <div class="stat-value" style="color:#d97706;">{{ $stats['dinilai'] }}</div>
            <div class="stat-label">Sedang Dinilai</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#d1fae5;"><i class="bi bi-check-circle-fill" style="color:#065f46;"></i></div>
            <div class="stat-value" style="color:#065f46;">{{ $stats['disetujui'] }}</div>
            <div class="stat-label">Disetujui</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#fee2e2;"><i class="bi bi-x-circle-fill" style="color:#dc2626;"></i></div>
            <div class="stat-value" style="color:#dc2626;">{{ $stats['ditolak'] }}</div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#fef3c7;"><i class="bi bi-arrow-repeat" style="color:#92400e;"></i></div>
            <div class="stat-value" style="color:#92400e;">{{ $stats['revisi'] }}</div>
            <div class="stat-label">Perlu Revisi</div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#f5f3ff;"><i class="bi bi-people-fill" style="color:#7c3aed;"></i></div>
            <div class="stat-value" style="color:#7c3aed;">{{ $stats['pemohon'] }}</div>
            <div class="stat-label">Total Pemohon</div>
        </div>
    </div>
</div>

{{-- Pengajuan Masuk (perlu tindakan) --}}
@php $pending = $stats['diajukan']; @endphp
@if($pending > 0)
<div class="alert-custom alert-warning-custom mb-4">
    <i class="bi bi-bell-fill"></i>
    <span>Terdapat <strong>{{ $pending }} pengajuan baru</strong> yang menunggu verifikasi Anda.</span>
    <a href="{{ route('admin.pengajuan.index', ['status' => 'diajukan']) }}" class="ms-2" style="color:inherit;font-weight:700;">Lihat Sekarang →</a>
</div>
@endif

{{-- Tabel Pengajuan Terbaru --}}
<div class="bg-white rounded-3 border">
    <div class="d-flex align-items-center justify-content-between p-4 border-bottom">
        <div>
            <h5 class="fw-700 mb-0" style="font-size:16px;color:#0f172a;">Pengajuan Terbaru</h5>
            <p style="font-size:13px;color:#64748b;margin-top:2px;">5 pengajuan terbaru yang masuk</p>
        </div>
        <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline-custom btn-sm-custom">
            Lihat Semua
        </a>
    </div>
    <div class="table-responsive">
        <table class="table-andalalin">
            <thead>
                <tr>
                    <th>No. Registrasi</th>
                    <th>Pemohon</th>
                    <th>Nama Proyek</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($terbaru as $item)
                <tr>
                    <td style="font-family:monospace;font-size:13px;">{{ $item->nomor_registrasi ?? 'Draft' }}</td>
                    <td>
                        <div style="font-weight:600;font-size:14px;">{{ $item->nama_pemohon }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $item->user->email ?? '' }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500;">{{ $item->nama_proyek }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $item->jenis_bangunan }}</div>
                    </td>
                    <td style="font-size:13px;color:#64748b;">{{ $item->created_at->format('d M Y') }}</td>
                    <td>{!! $item->status_badge !!}</td>
                    <td>
                        <a href="{{ route('admin.pengajuan.show', $item) }}" class="btn-outline-custom btn-sm-custom">
                            <i class="bi bi-eye"></i> Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4" style="color:#94a3b8;">Belum ada pengajuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
