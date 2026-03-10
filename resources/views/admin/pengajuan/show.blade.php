@extends('layouts.app')
@section('title', 'Review Pengajuan - Siandalan')
@section('page_title', 'Review Pengajuan')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.pengajuan.index') }}" style="font-size:13px;color:#64748b;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <h1 class="page-title mt-1">{{ $pengajuan->nama_proyek }}</h1>
        <span style="font-size:13px;font-family:monospace;background:#f1f5f9;padding:4px 10px;border-radius:6px;color:#475569;">
            {{ $pengajuan->nomor_registrasi ?? 'Draft' }}
        </span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        {!! $pengajuan->status_badge !!}
        @if($pengajuan->status === 'diajukan')
        <button type="button" class="btn-primary-custom btn-success-custom btn-sm-custom" data-bs-toggle="modal" data-bs-target="#modalVerifikasi">
            <i class="bi bi-patch-check"></i> Verifikasi
        </button>
        @endif
        @if(in_array($pengajuan->status, ['diverifikasi','dinilai']))
        <a href="{{ route('admin.pengajuan.penilaian', $pengajuan) }}" class="btn-primary-custom btn-sm-custom" style="background:#7c3aed;">
            <i class="bi bi-clipboard2-data"></i> Nilai
        </a>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Data Pemohon --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-person-fill me-2"></i>Data Pemohon</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama</label><div class="fw-600">{{ $pengajuan->nama_pemohon }}</div></div>
                <div class="col-md-6"><label class="form-label">Jabatan</label><div>{{ $pengajuan->jabatan_pemohon ?? '-' }}</div></div>
                <div class="col-md-6"><label class="form-label">No. HP/WA</label><div>{{ $pengajuan->no_hp_pemohon }}</div></div>
                <div class="col-md-6"><label class="form-label">Email</label><div>{{ $pengajuan->email_pemohon }}</div></div>
                <div class="col-md-6"><label class="form-label">Perusahaan/Instansi</label><div>{{ $pengajuan->nama_perusahaan ?? '-' }}</div></div>
                <div class="col-12"><label class="form-label">Alamat</label><div>{{ $pengajuan->alamat_pemohon }}</div></div>
            </div>
        </div>

        {{-- Data Proyek --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-building me-2"></i>Data Proyek</h5>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Proyek</label><div class="fw-600">{{ $pengajuan->nama_proyek }}</div></div>
                <div class="col-md-6"><label class="form-label">Jenis Bangunan</label><div>{{ $pengajuan->jenis_bangunan }}</div></div>
                <div class="col-12"><label class="form-label">Lokasi Proyek</label><div>{{ $pengajuan->lokasi_proyek }}</div></div>
                <div class="col-md-4"><label class="form-label">Kelurahan</label><div>{{ $pengajuan->kelurahan ?? '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Kecamatan</label><div>{{ $pengajuan->kecamatan ?? '-' }}</div></div>
                <div class="col-md-4"><label class="form-label">Kab/Kota</label><div>{{ $pengajuan->kabupaten_kota ?? '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Luas Lahan</label><div>{{ $pengajuan->luas_lahan ? number_format($pengajuan->luas_lahan,0,',','.') . ' m²' : '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Total Luas Lantai</label><div>{{ $pengajuan->total_luas_lantai ? number_format($pengajuan->total_luas_lantai,0,',','.') . ' m²' : '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Jml Lantai</label><div>{{ $pengajuan->jumlah_lantai ?? '-' }}</div></div>
                <div class="col-md-3"><label class="form-label">Kapasitas</label><div>{{ $pengajuan->kapasitas ? number_format($pengajuan->kapasitas) : '-' }}</div></div>
                <div class="col-md-6"><label class="form-label">Parkir Mobil</label><div>{{ $pengajuan->jumlah_parkir_mobil ?? '-' }} slot</div></div>
                <div class="col-md-6"><label class="form-label">Parkir Motor</label><div>{{ $pengajuan->jumlah_parkir_motor ?? '-' }} slot</div></div>
            </div>
        </div>

        {{-- Dokumen --}}
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-paperclip me-2"></i>Dokumen Pendukung ({{ $pengajuan->dokumen->count() }})</h5>
            @if($pengajuan->dokumen->isEmpty())
            <p style="color:#94a3b8;font-size:14px;">Belum ada dokumen diupload.</p>
            @else
            <div class="table-responsive">
                <table class="table-andalalin">
                    <thead><tr><th>Jenis Dokumen</th><th>Nama File</th><th>Ukuran</th><th>Status</th><th>Aksi Admin</th></tr></thead>
                    <tbody>
                        @foreach($pengajuan->dokumen as $dok)
                        <tr>
                            <td style="font-size:13px;">{{ $dok->jenis_dokumen }}</td>
                            <td style="font-size:13px;">{{ $dok->nama_file_asli }}</td>
                            <td style="font-size:12px;color:#64748b;">{{ $dok->ukuran_file_formatted }}</td>
                            <td>
                                @php
                                $sv = $dok->status_verifikasi;
                                $svClass = ['belum_diverifikasi'=>'status-diajukan','valid'=>'status-disetujui','tidak_valid'=>'status-ditolak'];
                                $svLabel = ['belum_diverifikasi'=>'Belum','valid'=>'Valid','tidak_valid'=>'Tidak Valid'];
                                @endphp
                                <span class="badge {{ $svClass[$sv]??'' }}">{{ $svLabel[$sv]??$sv }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.dokumen.download', $dok) }}" class="btn-outline-custom btn-sm-custom me-1">
                                    <i class="bi bi-download"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.dokumen.verifikasi', $dok) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status_verifikasi" value="{{ $sv === 'valid' ? 'tidak_valid' : 'valid' }}">
                                    <button type="submit" class="btn-primary-custom btn-sm-custom {{ $sv === 'valid' ? 'btn-danger-custom' : 'btn-success-custom' }}">
                                        {{ $sv === 'valid' ? 'Batalkan' : 'Valid' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Penilaian --}}
        @if($pengajuan->penilaian)
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-clipboard2-data-fill me-2"></i>Hasil Penilaian Teknis</h5>
            @php $p = $pengajuan->penilaian; @endphp
            <div class="row g-3">
                @if($p->bangkitan_perjalanan)<div class="col-md-6"><label class="form-label">Bangkitan Perjalanan</label><div>{{ number_format($p->bangkitan_perjalanan,2) }} smp/jam</div></div>@endif
                @if($p->tarikan_perjalanan)<div class="col-md-6"><label class="form-label">Tarikan Perjalanan</label><div>{{ number_format($p->tarikan_perjalanan,2) }} smp/jam</div></div>@endif
                @if($p->derajat_kejenuhan)<div class="col-md-4"><label class="form-label">Derajat Kejenuhan (V/C)</label><div>{{ $p->derajat_kejenuhan }}</div></div>@endif
                @if($p->tingkat_pelayanan)<div class="col-md-4"><label class="form-label">Tingkat Pelayanan</label><div>{{ $p->tingkat_pelayanan }}</div></div>@endif
                @if($p->rekomendasi_teknis)<div class="col-12"><label class="form-label">Rekomendasi Teknis</label><div style="background:#f8fafc;padding:10px;border-radius:8px;font-size:13px;">{{ $p->rekomendasi_teknis }}</div></div>@endif
                @if($p->alasan_keputusan)<div class="col-12"><label class="form-label">Alasan Keputusan</label><div style="background:#f8fafc;padding:10px;border-radius:8px;font-size:13px;">{{ $p->alasan_keputusan }}</div></div>@endif
                <div class="col-12"><label class="form-label">Penilai</label><div>{{ $p->penilai?->name ?? '-' }}</div></div>
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-info-circle-fill me-2"></i>Info Pengajuan</h5>
            <table style="width:100%;font-size:13px;">
                <tr><td style="color:#64748b;padding:6px 0;">No. Registrasi</td><td style="text-align:right;font-family:monospace;font-weight:600;">{{ $pengajuan->nomor_registrasi ?? '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Status</td><td style="text-align:right;">{!! $pengajuan->status_badge !!}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Diajukan</td><td style="text-align:right;">{{ $pengajuan->tanggal_diajukan?->format('d M Y') ?? '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Diverifikasi</td><td style="text-align:right;">{{ $pengajuan->tanggal_diverifikasi?->format('d M Y') ?? '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Verifikator</td><td style="text-align:right;">{{ $pengajuan->verifikator?->name ?? '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Keputusan</td><td style="text-align:right;">{{ $pengajuan->tanggal_keputusan?->format('d M Y') ?? '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:6px 0;">Dokumen</td><td style="text-align:right;">{{ $pengajuan->dokumen->count() }} file</td></tr>
            </table>
            @if($pengajuan->catatan_admin)
            <div class="alert-custom alert-warning-custom mt-3" style="font-size:13px;">
                <i class="bi bi-chat-quote"></i>
                <span>{{ $pengajuan->catatan_admin }}</span>
            </div>
            @endif
        </div>

        {{-- Timeline --}}
        <div class="bg-white rounded-3 border p-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-clock-history me-2"></i>Riwayat Status</h5>
            <div class="timeline">
                @forelse($pengajuan->riwayatStatus as $r)
                @php $dc = match($r->status_baru) { 'disetujui'=>'dot-success','ditolak'=>'dot-danger','revisi'=>'dot-warning',default=>'' }; @endphp
                <div class="timeline-item">
                    <div class="timeline-dot {{ $dc }}"></div>
                    <div class="timeline-time">{{ $r->created_at->format('d M Y H:i') }}</div>
                    <div class="timeline-title">{{ ucfirst(str_replace('_',' ',$r->status_baru)) }}</div>
                    @if($r->keterangan)<div class="timeline-desc">{{ $r->keterangan }}</div>@endif
                    @if($r->user)<div class="timeline-desc">oleh: {{ $r->user->name }}</div>@endif
                </div>
                @empty
                <p style="color:#94a3b8;font-size:13px;">Belum ada riwayat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Modal Verifikasi --}}
@if($pengajuan->status === 'diajukan')
<div class="modal fade" id="modalVerifikasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <form method="POST" action="{{ route('admin.pengajuan.verifikasi', $pengajuan) }}">
                @csrf
                <div class="modal-header" style="background:var(--primary);border-radius:16px 16px 0 0;">
                    <h5 class="modal-title" style="color:#fff;font-size:16px;"><i class="bi bi-patch-check me-2"></i>Verifikasi Pengajuan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Keputusan Verifikasi <span style="color:#ef4444;">*</span></label>
                        <div class="d-flex gap-3">
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="radio" name="aksi" value="terima" required> <span>✅ Terima & Verifikasi</span>
                            </label>
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="radio" name="aksi" value="revisi"> <span>🔄 Minta Revisi</span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan untuk pemohon..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom btn-success-custom">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
