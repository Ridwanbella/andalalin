@extends('layouts.app')
@section('title', 'Detail Pengajuan - Siandalan')
@section('page_title', 'Detail Pengajuan')

@section('content')
@php
$statusColor = match($pengajuan->status) {
    'draft' => '#64748b',
    'diajukan' => '#2563eb',
    'diverifikasi' => '#16a34a',
    'dinilai' => '#d97706',
    'disetujui' => '#065f46',
    'ditolak' => '#b91c1c',
    'revisi' => '#92400e',
    default => '#64748b',
};
@endphp

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('pemohon.dashboard') }}" style="font-size:13px;color:#64748b;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <h1 class="page-title mt-1">{{ $pengajuan->nama_proyek }}</h1>
        @if($pengajuan->nomor_registrasi)
        <span style="font-size:13px;font-family:monospace;background:#f1f5f9;padding:4px 10px;border-radius:6px;color:#475569;">
            {{ $pengajuan->nomor_registrasi }}
        </span>
        @endif
    </div>
    <div class="d-flex gap-2 flex-wrap">
        {!! $pengajuan->status_badge !!}
        @if(in_array($pengajuan->status, ['draft','revisi']))
        <a href="{{ route('pemohon.pengajuan.edit', $pengajuan) }}" class="btn-primary-custom btn-sm-custom" style="background:#d97706;">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('pemohon.pengajuan.upload', $pengajuan) }}" class="btn-primary-custom btn-sm-custom">
            <i class="bi bi-cloud-upload"></i> Upload Dokumen
        </a>
        <form method="POST" action="{{ route('pemohon.pengajuan.submit', $pengajuan) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn-primary-custom btn-sm-custom btn-success-custom" onclick="return confirm('Submit pengajuan ini?')">
                <i class="bi bi-send"></i> Submit
            </button>
        </form>
        @endif
        @if($pengajuan->status === 'diajukan' || $pengajuan->status === 'diverifikasi')
        <a href="{{ route('pemohon.pengajuan.upload', $pengajuan) }}" class="btn-primary-custom btn-sm-custom">
            <i class="bi bi-cloud-upload"></i> Upload Dokumen
        </a>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Data --}}
    <div class="col-lg-8">

        {{-- Data Pemohon --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-person-fill me-2"></i>Data Pemohon</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Pemohon</label><div class="fw-600">{{ $pengajuan->nama_pemohon }}</div></div>
                <div class="col-md-6"><label class="form-label">Jabatan</label><div>{{ $pengajuan->jabatan_pemohon ?? '-' }}</div></div>
                <div class="col-md-6"><label class="form-label">Nomor HP/WA</label><div>{{ $pengajuan->no_hp_pemohon }}</div></div>
                <div class="col-md-6"><label class="form-label">Email</label><div>{{ $pengajuan->email_pemohon }}</div></div>
                <div class="col-md-6"><label class="form-label">Perusahaan/Instansi</label><div>{{ $pengajuan->nama_perusahaan ?? '-' }}</div></div>
                <div class="col-12"><label class="form-label">Alamat</label><div>{{ $pengajuan->alamat_pemohon }}</div></div>
            </div>
        </div>

        {{-- Data Proyek --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-building me-2"></i>Data Proyek / Kegiatan</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Proyek</label><div class="fw-600">{{ $pengajuan->nama_proyek }}</div></div>
                <div class="col-md-6"><label class="form-label">Jenis Bangunan</label><div>{{ $pengajuan->jenis_bangunan }}{{ $pengajuan->jenis_bangunan_lainnya ? ' - ' . $pengajuan->jenis_bangunan_lainnya : '' }}</div></div>
                <div class="col-12"><label class="form-label">Lokasi Proyek</label><div>{{ $pengajuan->lokasi_proyek }}</div></div>
                <div class="col-md-4"><label class="form-label">Kelurahan</label><div>{{ $pengajuan->kelurahan ?? '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Kecamatan</label><div>{{ $pengajuan->kecamatan ?? '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Kab/Kota</label><div>{{ $pengajuan->kabupaten_kota ?? '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Luas Lahan</label><div>{{ $pengajuan->luas_lahan ? number_format($pengajuan->luas_lahan, 0, ',', '.') . ' m²' : '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Luas Lantai Dasar</label><div>{{ $pengajuan->luas_lantai_dasar ? number_format($pengajuan->luas_lantai_dasar, 0, ',', '.') . ' m²' : '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Total Luas Lantai</label><div>{{ $pengajuan->total_luas_lantai ? number_format($pengajuan->total_luas_lantai, 0, ',', '.') . ' m²' : '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Jumlah Lantai</label><div>{{ $pengajuan->jumlah_lantai ?? '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Kapasitas</label><div>{{ $pengajuan->kapasitas ? number_format($pengajuan->kapasitas) : '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Parkir Mobil</label><div>{{ $pengajuan->jumlah_parkir_mobil ?? '-' }} slot</div></div>
                <div class="col-md-4"><label class="form-label">Parkir Motor</label><div>{{ $pengajuan->jumlah_parkir_motor ?? '-' }} slot</div></div>
                <div class="col-12"><label class="form-label">Tahun Rencana Operasi</label><div>{{ $pengajuan->tahun_rencana_operasi ?? '-' }}</div></div>
            </div>
        </div>

        {{-- Dokumen --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin:0;"><i class="bi bi-paperclip me-2"></i>Dokumen Pendukung</h5>
                @if(in_array($pengajuan->status, ['draft','revisi','diajukan','diverifikasi']))
                <a href="{{ route('pemohon.pengajuan.upload', $pengajuan) }}" class="btn-outline-custom btn-sm-custom">
                    <i class="bi bi-cloud-upload"></i> Upload
                </a>
                @endif
            </div>
            @if($pengajuan->dokumen->isEmpty())
            <p style="color:#94a3b8;font-size:14px;">Belum ada dokumen yang diupload.</p>
            @else
            <div class="table-responsive">
                <table class="table-andalalin">
                    <thead><tr><th>Jenis Dokumen</th><th>Nama File</th><th>Ukuran</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($pengajuan->dokumen as $dok)
                        <tr>
                            <td style="font-size:13px;">{{ $dok->jenis_dokumen }}{{ $dok->nama_dokumen_lainnya ? ' - '.$dok->nama_dokumen_lainnya : '' }}</td>
                            <td style="font-size:13px;">{{ $dok->nama_file_asli }}</td>
                            <td style="font-size:12px;color:#64748b;">{{ $dok->ukuran_file_formatted }}</td>
                            <td>
                                @php
                                $sv = $dok->status_verifikasi;
                                $svLabel = ['belum_diverifikasi'=>'Belum Diverifikasi','valid'=>'Valid','tidak_valid'=>'Tidak Valid'];
                                $svClass = ['belum_diverifikasi'=>'status-diajukan','valid'=>'status-disetujui','tidak_valid'=>'status-ditolak'];
                                @endphp
                                <span class="badge {{ $svClass[$sv] ?? '' }}">{{ $svLabel[$sv] ?? $sv }}</span>
                            </td>
                            <td>
                                <a href="{{ route('pemohon.dokumen.download', $dok) }}" class="btn-outline-custom btn-sm-custom">
                                    <i class="bi bi-download"></i>
                                </a>
                                @if(in_array($pengajuan->status, ['draft','revisi']))
                                <form method="POST" action="{{ route('pemohon.dokumen.destroy', $dok) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-primary-custom btn-sm-custom btn-danger-custom ms-1"
                                        onclick="return confirm('Hapus dokumen ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Hasil Penilaian --}}
        @if($pengajuan->penilaian)
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-clipboard2-data-fill me-2"></i>Hasil Penilaian Teknis</h5>
            @php $p = $pengajuan->penilaian; @endphp
            <div class="row g-3">
                @if($p->bangkitan_perjalanan)
                <div class="col-md-6"><label class="form-label">Bangkitan Perjalanan</label><div>{{ number_format($p->bangkitan_perjalanan, 2) }} smp/jam</div></div>
                <div class="col-md-6"><label class="form-label">Tarikan Perjalanan</label><div>{{ number_format($p->tarikan_perjalanan, 2) }} smp/jam</div></div>
                <div class="col-md-4"><label class="form-label">Volume Lalu Lintas</label><div>{{ number_format($p->volume_lalu_lintas, 2) }} smp/jam</div></div>
                <div class="col-md-4"><label class="form-label">Derajat Kejenuhan (V/C)</label><div>{{ $p->derajat_kejenuhan ?? '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Tingkat Pelayanan</label><div>{{ $p->tingkat_pelayanan ?? '-' }}</div></div>
                @endif
                @if($p->rekomendasi_teknis)
                <div class="col-12"><label class="form-label">Rekomendasi Teknis</label><div style="background:#f8fafc;padding:10px;border-radius:8px;font-size:13px;">{{ $p->rekomendasi_teknis }}</div></div>
                @endif
                @if($p->alasan_keputusan)
                <div class="col-12"><label class="form-label">Alasan Keputusan</label><div style="background:#f8fafc;padding:10px;border-radius:8px;font-size:13px;">{{ $p->alasan_keputusan }}</div></div>
                @endif
                <div class="col-12">
                    <label class="form-label">Dinilai oleh</label>
                    <div>{{ $p->penilai ? $p->penilai->name : '-' }} &bull; {{ $pengajuan->tanggal_keputusan ? $pengajuan->tanggal_keputusan->format('d M Y H:i') : '' }}</div>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Kolom Kanan: Timeline & Info --}}
    <div class="col-lg-4">

        {{-- Info Status --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-info-circle-fill me-2"></i>Informasi Pengajuan</h5>
            <table style="width:100%;font-size:13px;">
                <tr><td style="color:#64748b;padding:6px 0;">No. Registrasi</td><td style="text-align:right;font-weight:600;font-family:monospace;">{{ $pengajuan->nomor_registrasi ?? 'Draft' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Status</td><td style="text-align:right;">{!! $pengajuan->status_badge !!}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Tanggal Diajukan</td><td style="text-align:right;">{{ $pengajuan->tanggal_diajukan ? $pengajuan->tanggal_diajukan->format('d M Y') : '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Tanggal Diverifikasi</td><td style="text-align:right;">{{ $pengajuan->tanggal_diverifikasi ? $pengajuan->tanggal_diverifikasi->format('d M Y') : '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Tanggal Keputusan</td><td style="text-align:right;">{{ $pengajuan->tanggal_keputusan ? $pengajuan->tanggal_keputusan->format('d M Y') : '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Jumlah Dokumen</td><td style="text-align:right;">{{ $pengajuan->dokumen->count() }} file</td></tr>
            </table>
            @if($pengajuan->catatan_admin)
            <div class="alert-custom alert-warning-custom mt-3" style="font-size:13px;">
                <i class="bi bi-chat-quote-fill"></i>
                <span><strong>Catatan Admin:</strong> {{ $pengajuan->catatan_admin }}</span>
            </div>
            @endif
            @if($pengajuan->alasan_penolakan)
            <div class="alert-custom alert-error-custom mt-3" style="font-size:13px;">
                <i class="bi bi-x-circle-fill"></i>
                <span><strong>Alasan Penolakan:</strong> {{ $pengajuan->alasan_penolakan }}</span>
            </div>
            @endif
        </div>

        {{-- Timeline --}}
        <div class="bg-white rounded-3 border p-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-clock-history me-2"></i>Riwayat Status</h5>
            @if($pengajuan->riwayatStatus->isEmpty())
            <p style="color:#94a3b8;font-size:13px;">Belum ada riwayat.</p>
            @else
            <div class="timeline">
                @foreach($pengajuan->riwayatStatus as $r)
                @php
                $dotClass = match($r->status_baru) {
                    'disetujui' => 'dot-success',
                    'ditolak' => 'dot-danger',
                    'revisi' => 'dot-warning',
                    default => '',
                };
                @endphp
                <div class="timeline-item">
                    <div class="timeline-dot {{ $dotClass }}"></div>
                    <div class="timeline-time">{{ $r->created_at->format('d M Y H:i') }}</div>
                    <div class="timeline-title">{{ ucfirst(str_replace('_', ' ', $r->status_baru)) }}</div>
                    @if($r->keterangan)<div class="timeline-desc">{{ $r->keterangan }}</div>@endif
                    @if($r->user)<div class="timeline-desc">oleh: {{ $r->user->name }}</div>@endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
