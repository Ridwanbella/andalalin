@extends('layouts.app')
@section('title', 'Upload Dokumen - Siandalan')
@section('page_title', 'Upload Dokumen Persyaratan')

@section('content')
<div class="mb-4">
    <a href="{{ route('pemohon.pengajuan.show', $pengajuan) }}" style="font-size:13px;color:#64748b;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pengajuan</a>
    <h1 class="page-title mt-1">Upload Dokumen</h1>
    <p class="page-subtitle">{{ $pengajuan->nama_proyek }} &bull; {{ $pengajuan->nomor_registrasi ?? 'Draft' }}</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="bg-white rounded-3 border p-4 mb-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:20px;"><i class="bi bi-cloud-upload-fill me-2"></i>Upload Dokumen Baru</h5>
            <form method="POST" action="{{ route('pemohon.dokumen.store', $pengajuan) }}" enctype="multipart/form-data">
                @csrf
                @if($errors->any())
                <div class="alert-custom alert-error-custom mb-3">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Jenis Dokumen <span style="color:#ef4444;">*</span></label>
                    <select name="jenis_dokumen" class="form-select" required onchange="toggleNamaLainnya(this)">
                        <option value="">-- Pilih Jenis Dokumen --</option>
                        @foreach(['KTP Pemohon','NPWP','Akta Pendirian Perusahaan','Surat Permohonan','Izin Mendirikan Bangunan (IMB/PBG)','Gambar Site Plan','Gambar Denah Bangunan','Dokumen Studi Andalalin','Surat Kuasa','Lainnya'] as $j)
                        <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3" id="field_nama_lainnya" style="display:none;">
                    <label class="form-label">Nama Dokumen</label>
                    <input type="text" name="nama_dokumen_lainnya" class="form-control" placeholder="Nama dokumen lainnya">
                </div>
                <div class="mb-4">
                    <label class="form-label">Pilih File <span style="color:#ef4444;">*</span></label>
                    <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    <div style="font-size:12px;color:#94a3b8;margin-top:6px;">Format: PDF, JPG, PNG. Maks: 10 MB</div>
                </div>
                <button type="submit" class="btn-primary-custom w-100">
                    <i class="bi bi-cloud-upload"></i> Upload Dokumen
                </button>
            </form>
        </div>

        @if(in_array($pengajuan->status, ['draft','revisi']))
        <div class="bg-white rounded-3 border p-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:12px;"><i class="bi bi-send-fill me-2"></i>Submit Pengajuan</h5>
            <p style="font-size:13px;color:#64748b;margin-bottom:16px;">Setelah semua dokumen diupload, submit pengajuan untuk diproses oleh Dishub.</p>
            <form method="POST" action="{{ route('pemohon.pengajuan.submit', $pengajuan) }}">
                @csrf
                <button type="submit" class="btn-primary-custom btn-success-custom w-100" onclick="return confirm('Submit pengajuan ini sekarang?')">
                    <i class="bi bi-send"></i> Submit Pengajuan
                </button>
            </form>
        </div>
        @endif
    </div>

    <div class="col-lg-6">
        <div class="bg-white rounded-3 border p-4">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-files me-2"></i>Dokumen yang Sudah Diupload ({{ $dokumen->count() }})</h5>

            {{-- Checklist persyaratan --}}
            @php
            $jenisWajib = ['KTP Pemohon','NPWP','Surat Permohonan','Dokumen Studi Andalalin'];
            $jenisUploaded = $dokumen->pluck('jenis_dokumen')->toArray();
            @endphp
            <div class="mb-4">
                <p style="font-size:12px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px;">Kelengkapan Persyaratan Wajib</p>
                <div class="d-flex flex-column gap-2">
                    @foreach($jenisWajib as $jw)
                    @php $uploaded = in_array($jw, $jenisUploaded); @endphp
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                        <i class="bi {{ $uploaded ? 'bi-check-circle-fill' : 'bi-circle' }}" style="color:{{ $uploaded ? '#16a34a' : '#cbd5e1' }};"></i>
                        <span style="color:{{ $uploaded ? '#15803d' : '#94a3b8' }};">{{ $jw }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($dokumen->isEmpty())
            <div class="text-center py-3">
                <i class="bi bi-folder-x" style="font-size:36px;color:#cbd5e1;"></i>
                <p style="color:#94a3b8;font-size:13px;margin-top:8px;">Belum ada dokumen diupload.</p>
            </div>
            @else
            <div class="d-flex flex-column gap-3">
                @foreach($dokumen as $dok)
                <div style="background:#f8fafc;border-radius:10px;padding:12px 14px;border:1px solid #e2e8f0;">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $dok->jenis_dokumen }}{{ $dok->nama_dokumen_lainnya ? ' - '.$dok->nama_dokumen_lainnya : '' }}
                            </div>
                            <div style="font-size:12px;color:#94a3b8;margin-top:2px;">
                                {{ $dok->nama_file_asli }} &bull; {{ $dok->ukuran_file_formatted }}
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1 flex-shrink-0">
                            <a href="{{ route('pemohon.dokumen.download', $dok) }}" class="btn-outline-custom btn-sm-custom">
                                <i class="bi bi-download"></i>
                            </a>
                            @if(in_array($pengajuan->status, ['draft','revisi']))
                            <form method="POST" action="{{ route('pemohon.dokumen.destroy', $dok) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-primary-custom btn-sm-custom btn-danger-custom" onclick="return confirm('Hapus?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleNamaLainnya(select) {
    document.getElementById('field_nama_lainnya').style.display = select.value === 'Lainnya' ? 'block' : 'none';
}
</script>
@endsection
