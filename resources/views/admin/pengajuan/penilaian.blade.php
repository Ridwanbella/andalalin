@extends('layouts.app')
@section('title', 'Form Penilaian Teknis - Siandalan')
@section('page_title', 'Penilaian Teknis Andalalin')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.pengajuan.show', $pengajuan) }}" style="font-size:13px;color:#64748b;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <h1 class="page-title mt-1">Form Penilaian Teknis</h1>
    <p class="page-subtitle">{{ $pengajuan->nama_proyek }} &bull; {{ $pengajuan->nomor_registrasi }}</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.pengajuan.penilaian.store', $pengajuan) }}">
            @csrf
            @if($errors->any())
            <div class="alert-custom alert-error-custom mb-4">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>@foreach($errors->all() as $e)<small>• {{ $e }}</small><br>@endforeach</div>
            </div>
            @endif

            {{-- Data Teknis Lalu Lintas --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:20px;"><i class="bi bi-bar-chart-fill me-2"></i>Analisis Lalu Lintas</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Bangkitan Perjalanan (smp/jam)</label>
                        <input type="number" name="bangkitan_perjalanan" class="form-control" step="0.01" min="0"
                            value="{{ old('bangkitan_perjalanan', $penilaian?->bangkitan_perjalanan) }}" placeholder="0.00">
                        <div style="font-size:12px;color:#94a3b8;margin-top:4px;">Lalu lintas yang keluar dari kawasan</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tarikan Perjalanan (smp/jam)</label>
                        <input type="number" name="tarikan_perjalanan" class="form-control" step="0.01" min="0"
                            value="{{ old('tarikan_perjalanan', $penilaian?->tarikan_perjalanan) }}" placeholder="0.00">
                        <div style="font-size:12px;color:#94a3b8;margin-top:4px;">Lalu lintas yang masuk ke kawasan</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Volume Lalu Lintas (smp/jam)</label>
                        <input type="number" name="volume_lalu_lintas" class="form-control" step="0.01" min="0"
                            value="{{ old('volume_lalu_lintas', $penilaian?->volume_lalu_lintas) }}" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kapasitas Jalan (smp/jam)</label>
                        <input type="number" name="kapasitas_jalan" class="form-control" step="0.01" min="0"
                            value="{{ old('kapasitas_jalan', $penilaian?->kapasitas_jalan) }}" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Derajat Kejenuhan (V/C Ratio)</label>
                        <input type="number" name="derajat_kejenuhan" class="form-control" step="0.001" min="0" max="9.999"
                            value="{{ old('derajat_kejenuhan', $penilaian?->derajat_kejenuhan) }}" placeholder="0.000">
                        <div style="font-size:12px;color:#94a3b8;margin-top:4px;">V/C &lt; 0.75: Baik | &gt; 1.0: Jenuh</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tingkat Pelayanan</label>
                        <select name="tingkat_pelayanan" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach(['A'=>'A - Sangat Baik','B'=>'B - Baik','C'=>'C - Cukup','D'=>'D - Kurang','E'=>'E - Buruk','F'=>'F - Sangat Buruk'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('tingkat_pelayanan', $penilaian?->tingkat_pelayanan) == $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Rekomendasi --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:20px;"><i class="bi bi-card-text me-2"></i>Rekomendasi</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Rekomendasi Teknis</label>
                        <textarea name="rekomendasi_teknis" class="form-control" rows="4"
                            placeholder="Tuliskan rekomendasi teknis dari hasil analisis lalu lintas...">{{ old('rekomendasi_teknis', $penilaian?->rekomendasi_teknis) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Rekomendasi Mitigasi</label>
                        <textarea name="rekomendasi_mitigasi" class="form-control" rows="3"
                            placeholder="Langkah-langkah mitigasi dampak lalu lintas yang harus dipenuhi...">{{ old('rekomendasi_mitigasi', $penilaian?->rekomendasi_mitigasi) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="catatan_penilaian" class="form-control" rows="2"
                            placeholder="Catatan penilaian lainnya...">{{ old('catatan_penilaian', $penilaian?->catatan_penilaian) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Keputusan --}}
            <div class="bg-white rounded-3 border p-4 mb-4">
                <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:20px;"><i class="bi bi-gavel me-2"></i>Keputusan Akhir <span style="color:#ef4444;">*</span></h5>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex gap-3 flex-wrap mb-3">
                            <label style="flex:1;min-width:160px;border:2px solid #e2e8f0;border-radius:12px;padding:16px;cursor:pointer;transition:all 0.2s;" id="lbl-setujui">
                                <input type="radio" name="hasil" value="disetujui" {{ old('hasil',$penilaian?->hasil)=='disetujui'?'checked':'' }} onchange="updateKeputusan()">
                                <div style="margin-top:8px;font-weight:600;color:#16a34a;"><i class="bi bi-check-circle-fill me-1"></i>Disetujui</div>
                                <div style="font-size:12px;color:#94a3b8;">Pengajuan memenuhi syarat</div>
                            </label>
                            <label style="flex:1;min-width:160px;border:2px solid #e2e8f0;border-radius:12px;padding:16px;cursor:pointer;transition:all 0.2s;" id="lbl-revisi">
                                <input type="radio" name="hasil" value="revisi" {{ old('hasil',$penilaian?->hasil)=='revisi'?'checked':'' }} onchange="updateKeputusan()">
                                <div style="margin-top:8px;font-weight:600;color:#d97706;"><i class="bi bi-arrow-repeat me-1"></i>Perlu Revisi</div>
                                <div style="font-size:12px;color:#94a3b8;">Perlu perbaikan dokumen</div>
                            </label>
                            <label style="flex:1;min-width:160px;border:2px solid #e2e8f0;border-radius:12px;padding:16px;cursor:pointer;transition:all 0.2s;" id="lbl-tolak">
                                <input type="radio" name="hasil" value="ditolak" {{ old('hasil',$penilaian?->hasil)=='ditolak'?'checked':'' }} onchange="updateKeputusan()">
                                <div style="margin-top:8px;font-weight:600;color:#dc2626;"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</div>
                                <div style="font-size:12px;color:#94a3b8;">Tidak memenuhi syarat</div>
                            </label>
                        </div>
                        @error('hasil')<div style="font-size:12px;color:#ef4444;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alasan/Dasar Keputusan <span style="color:#ef4444;">*</span></label>
                        <textarea name="alasan_keputusan" class="form-control @error('alasan_keputusan') is-invalid @enderror" rows="4" required
                            placeholder="Uraikan dasar hukum dan pertimbangan teknis keputusan ini...">{{ old('alasan_keputusan', $penilaian?->alasan_keputusan) }}</textarea>
                        @error('alasan_keputusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('admin.pengajuan.show', $pengajuan) }}" class="btn-outline-custom">Batal</a>
                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-save-fill"></i> Simpan Penilaian & Keputusan
                </button>
            </div>
        </form>
    </div>

    {{-- Info Proyek --}}
    <div class="col-lg-4">
        <div class="bg-white rounded-3 border p-4 sticky-top" style="top:80px;">
            <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:16px;"><i class="bi bi-building me-2"></i>Ringkasan Proyek</h5>
            <table style="width:100%;font-size:13px;">
                <tr><td style="color:#64748b;padding:5px 0;">Nama Proyek</td><td style="text-align:right;font-weight:600;">{{ Str::limit($pengajuan->nama_proyek, 30) }}</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Jenis</td><td style="text-align:right;">{{ $pengajuan->jenis_bangunan }}</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Lokasi</td><td style="text-align:right;">{{ $pengajuan->kabupaten_kota }}</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Luas Lahan</td><td style="text-align:right;">{{ $pengajuan->luas_lahan ? number_format($pengajuan->luas_lahan,0,',','.') . ' m²' : '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Total Luas Lantai</td><td style="text-align:right;">{{ $pengajuan->total_luas_lantai ? number_format($pengajuan->total_luas_lantai,0,',','.') . ' m²' : '-' }}</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Parkir Mobil</td><td style="text-align:right;">{{ $pengajuan->jumlah_parkir_mobil ?? '-' }} slot</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Parkir Motor</td><td style="text-align:right;">{{ $pengajuan->jumlah_parkir_motor ?? '-' }} slot</td></tr>
                <tr><td style="color:#64748b;padding:5px 0;">Dokumen</td><td style="text-align:right;">{{ $pengajuan->dokumen->count() }} file</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateKeputusan() {
    const val = document.querySelector('[name="hasil"]:checked')?.value;
    const labels = { disetujui: 'lbl-setujui', revisi: 'lbl-revisi', ditolak: 'lbl-tolak' };
    const colors = { disetujui: '#16a34a', revisi: '#d97706', ditolak: '#dc2626' };
    Object.keys(labels).forEach(k => {
        const el = document.getElementById(labels[k]);
        el.style.borderColor = k === val ? colors[k] : '#e2e8f0';
        el.style.background = k === val ? (k === 'disetujui' ? '#f0fdf4' : k === 'revisi' ? '#fffbeb' : '#fef2f2') : '#fff';
    });
}
updateKeputusan();
</script>
@endsection
