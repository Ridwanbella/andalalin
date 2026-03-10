@extends('layouts.app')
@section('title', 'Dashboard Pemohon - Siandalan')
@section('page_title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Selamat Datang, {{ Auth::user()->name }} 👋</h1>
    <p class="page-subtitle">Monitor dan kelola seluruh pengajuan Andalalin Anda melalui portal ini.</p>
</div>

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#eff6ff;">
                <i class="bi bi-folder2-open" style="color:#3b82f6;"></i>
            </div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Pengajuan</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#f1f5f9;">
                <i class="bi bi-pencil-square" style="color:#64748b;"></i>
            </div>
            <div class="stat-value">{{ $stats['draft'] }}</div>
            <div class="stat-label">Draft</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#fff7ed;">
                <i class="bi bi-hourglass-split" style="color:#f59e0b;"></i>
            </div>
            <div class="stat-value">{{ $stats['proses'] }}</div>
            <div class="stat-label">Sedang Diproses</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#f0fdf4;">
                <i class="bi bi-check-circle-fill" style="color:#16a34a;"></i>
            </div>
            <div class="stat-value">{{ $stats['disetujui'] }}</div>
            <div class="stat-label">Disetujui</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto" style="background:#fef2f2;">
                <i class="bi bi-x-circle-fill" style="color:#dc2626;"></i>
            </div>
            <div class="stat-value">{{ $stats['ditolak'] }}</div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-stat text-center" style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));cursor:pointer;" onclick="window.location='{{ route('pemohon.pengajuan.create') }}'">
            <div class="stat-icon mx-auto" style="background:rgba(255,255,255,0.15);">
                <i class="bi bi-plus-circle-fill" style="color:#fff;"></i>
            </div>
            <div class="stat-value" style="color:#fff;font-size:16px;">Baru</div>
            <div class="stat-label" style="color:rgba(255,255,255,0.8);">Buat Pengajuan</div>
        </div>
    </div>
</div>

{{-- Daftar Pengajuan --}}
<div class="bg-white rounded-3 border" style="border-color:#e2e8f0!important;">
    <div class="d-flex align-items-center justify-content-between p-4 border-bottom">
        <div>
            <h5 class="fw-700 mb-0" style="font-size:16px;color:#0f172a;">Daftar Pengajuan Saya</h5>
            <p style="font-size:13px;color:#64748b;margin-top:2px;">Semua pengajuan Andalalin yang pernah dibuat</p>
        </div>
        <a href="{{ route('pemohon.pengajuan.create') }}" class="btn-primary-custom">
            <i class="bi bi-plus-lg"></i> Buat Pengajuan Baru
        </a>
    </div>

    @if($pengajuan->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-inbox" style="font-size:48px;color:#cbd5e1;"></i>
        <p class="mt-3" style="color:#94a3b8;font-size:15px;">Anda belum memiliki pengajuan.</p>
        <a href="{{ route('pemohon.pengajuan.create') }}" class="btn-primary-custom mt-2">
            <i class="bi bi-plus-lg"></i> Buat Pengajuan Pertama
        </a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table-andalalin">
            <thead>
                <tr>
                    <th>No. Registrasi</th>
                    <th>Nama Proyek</th>
                    <th>Jenis Bangunan</th>
                    <th>Tanggal Diajukan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengajuan as $item)
                <tr>
                    <td>
                        <span style="font-family:monospace;font-size:13px;background:#f1f5f9;padding:3px 8px;border-radius:6px;color:#475569;">
                            {{ $item->nomor_registrasi ?? 'Draft' }}
                        </span>
                    </td>
                    <td>
                        <div style="font-weight:600;color:#0f172a;">{{ $item->nama_proyek }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $item->lokasi_proyek }}</div>
                    </td>
                    <td style="font-size:13px;color:#475569;">{{ $item->jenis_bangunan }}</td>
                    <td style="font-size:13px;color:#64748b;">
                        {{ $item->tanggal_diajukan ? $item->tanggal_diajukan->format('d M Y') : '-' }}
                    </td>
                    <td>{!! $item->status_badge !!}</td>
                    <td>
                        <a href="{{ route('pemohon.pengajuan.show', $item) }}" class="btn-outline-custom btn-sm-custom">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                        @if(in_array($item->status, ['draft','revisi']))
                        <a href="{{ route('pemohon.pengajuan.edit', $item) }}" class="btn-primary-custom btn-sm-custom ms-1" style="background:#d97706;">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
